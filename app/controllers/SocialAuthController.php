<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/OAuthAccount.php';
require_once ROOT_PATH . '/app/models/ArtistProfile.php';

/**
 * ورود/ثبت‌نام با اکانت گوگل، X، اینستاگرام و تلگرام.
 *
 * نکته‌ی مهم درباره‌ی اینستاگرام: از پایان ۲۰۲۴ متا «ورود با اینستاگرام» برای
 * کاربران عادی رو حذف کرده — فقط صاحبان اکانت بیزینسی/کریتور می‌تونن با این
 * روش وارد بشن؛ کاربر عادی اینستاگرام این دکمه رو نمی‌تونه استفاده کنه (محدودیت
 * خود متاست، نه چیزی که اینجا قابل دور زدن باشه).
 *
 * کاربرانی که با این روش‌ها می‌سازن ایمیل واقعی ندارن (تلگرام اصلاً ایمیل نمی‌ده)،
 * پس یه ایمیل موقت و یکتا براشون ساخته می‌شه که می‌تونن بعداً از «تنظیمات حساب»
 * عوضش کنن.
 */
class SocialAuthController extends Controller
{
    // ============ گوگل ============
    public function google(): void
    {
        if (!GOOGLE_CLIENT_ID || !GOOGLE_CLIENT_SECRET) { $this->notConfigured('این روش ورود هنوز توسط مدیر سایت فعال نشده است.'); }
        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;
        $params = http_build_query([
            'client_id'     => GOOGLE_CLIENT_ID,
            'redirect_uri'  => OAUTH_CALLBACK_BASE . '/google/callback',
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'state'         => $state,
        ]);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $params);
        exit;
    }

    public function googleCallback(): void
    {
        $this->checkState();
        $code = $_GET['code'] ?? '';
        $token = $this->postJson('https://oauth2.googleapis.com/token', [
            'client_id'     => GOOGLE_CLIENT_ID,
            'client_secret' => GOOGLE_CLIENT_SECRET,
            'code'          => $code,
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => OAUTH_CALLBACK_BASE . '/google/callback',
        ]);
        $access = $token['access_token'] ?? null;
        if (!$access) { $this->oauthFailed(); }

        $profile = $this->getJson('https://www.googleapis.com/oauth2/v3/userinfo', $access);
        $this->loginOrRegister('google', $profile['sub'] ?? '', $profile['email'] ?? null, $profile['name'] ?? 'کاربر گوگل');
    }

    // ============ X (Twitter) — OAuth2 با PKCE ============
    public function x(): void
    {
        if (!X_CLIENT_ID || !X_CLIENT_SECRET) { $this->notConfigured('این روش ورود هنوز توسط مدیر سایت فعال نشده است.'); }
        $state = bin2hex(random_bytes(16));
        $verifier = bin2hex(random_bytes(32));
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
        $_SESSION['oauth_state'] = $state;
        $_SESSION['pkce_verifier'] = $verifier;
        $params = http_build_query([
            'response_type'         => 'code',
            'client_id'             => X_CLIENT_ID,
            'redirect_uri'          => OAUTH_CALLBACK_BASE . '/x/callback',
            'scope'                 => 'tweet.read users.read',
            'state'                 => $state,
            'code_challenge'        => $challenge,
            'code_challenge_method' => 'S256',
        ]);
        header('Location: https://twitter.com/i/oauth2/authorize?' . $params);
        exit;
    }

    public function xCallback(): void
    {
        $this->checkState();
        $code = $_GET['code'] ?? '';
        $verifier = $_SESSION['pkce_verifier'] ?? '';
        unset($_SESSION['pkce_verifier']);

        $ch = curl_init('https://api.twitter.com/2/oauth2/token');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_USERPWD        => X_CLIENT_ID . ':' . X_CLIENT_SECRET,
            CURLOPT_POSTFIELDS     => http_build_query([
                'grant_type'    => 'authorization_code',
                'code'          => $code,
                'redirect_uri'  => OAUTH_CALLBACK_BASE . '/x/callback',
                'code_verifier' => $verifier,
            ]),
        ]);
        $res = json_decode(curl_exec($ch) ?: '', true);
        curl_close($ch);
        $access = $res['access_token'] ?? null;
        if (!$access) { $this->oauthFailed(); }

        $profile = $this->getJson('https://api.twitter.com/2/users/me', $access);
        $data = $profile['data'] ?? [];
        // ایکس ایمیل نمی‌ده؛ ایمیل موقت ساخته می‌شه
        $this->loginOrRegister('x', $data['id'] ?? '', null, $data['name'] ?? 'کاربر X');
    }

    // ============ اینستاگرام (Business Login) ============
    public function instagram(): void
    {
        if (!INSTAGRAM_CLIENT_ID || !INSTAGRAM_CLIENT_SECRET) { $this->notConfigured('این روش ورود هنوز توسط مدیر سایت فعال نشده است.'); }
        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth_state'] = $state;
        $params = http_build_query([
            'client_id'     => INSTAGRAM_CLIENT_ID,
            'redirect_uri'  => OAUTH_CALLBACK_BASE . '/instagram/callback',
            'response_type' => 'code',
            'scope'         => 'instagram_business_basic',
            'state'         => $state,
        ]);
        header('Location: https://www.instagram.com/oauth/authorize?' . $params);
        exit;
    }

    public function instagramCallback(): void
    {
        $this->checkState();
        $code = $_GET['code'] ?? '';
        $res = $this->postJson('https://api.instagram.com/oauth/access_token', [
            'client_id'     => INSTAGRAM_CLIENT_ID,
            'client_secret' => INSTAGRAM_CLIENT_SECRET,
            'grant_type'    => 'authorization_code',
            'redirect_uri'  => OAUTH_CALLBACK_BASE . '/instagram/callback',
            'code'          => $code,
        ]);
        $access = $res['access_token'] ?? null;
        $igUserId = $res['user_id'] ?? null;
        if (!$access || !$igUserId) { $this->oauthFailed(); }

        $profile = $this->getJson("https://graph.instagram.com/v21.0/{$igUserId}?fields=username", $access);
        $this->loginOrRegister('instagram', (string) $igUserId, null, $profile['username'] ?? 'کاربر اینستاگرام');
    }

    // ============ تلگرام (Login Widget) ============
    /** ورودی این متد از ویجت جاوااسکریپت تلگرامه، نه یه ریدایرکت OAuth معمولی */
    public function telegramCallback(): void
    {
        if (!TELEGRAM_BOT_TOKEN) { $this->notConfigured(); }
        $data = $_GET;
        $hash = $data['hash'] ?? '';
        unset($data['hash']);

        // اعتبارسنجی امضا طبق مستندات رسمی تلگرام
        ksort($data);
        $checkString = implode("\n", array_map(fn($k) => "$k=" . $data[$k], array_keys($data)));
        $secretKey = hash('sha256', TELEGRAM_BOT_TOKEN, true);
        $calcHash = hash_hmac('sha256', $checkString, $secretKey);

        if (!hash_equals($calcHash, $hash) || (time() - (int) ($data['auth_date'] ?? 0)) > 86400) {
            $this->oauthFailed();
        }

        $name = trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')) ?: 'کاربر تلگرام';
        $this->loginOrRegister('telegram', (string) $data['id'], null, $name);
    }

    // ============ کمکی‌ها ============
    private function loginOrRegister(string $provider, string $providerId, ?string $email, string $displayName): void
    {
        if ($providerId === '') { $this->oauthFailed(); }
        $oauthModel = new OAuthAccount();
        $userModel  = new User();

        $link = $oauthModel->findByProvider($provider, $providerId);
        if ($link) {
            $user = $userModel->find($link['user_id']);
        } else {
            $existing = $email ? $userModel->findByEmail($email) : false;
            if ($existing) {
                $user = $existing;
            } else {
                $finalEmail = $email ?: ($provider . '_' . $providerId . '@oauth.arthubpersia.local');
                $baseUsername = preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $displayName)) ?: $provider . 'user';
                $username = mb_substr($baseUsername, 0, 20) . rand(100, 999);
                $userId = $userModel->register([
                    'role'          => 'client',
                    'full_name'     => $displayName,
                    'username'      => $username,
                    'email'         => $finalEmail,
                    'password_hash' => bin2hex(random_bytes(16)), // کاربر با رمز وارد نمی‌شه؛ می‌تونه بعداً از تنظیمات حساب رمز بذاره
                ]);
                $user = $userModel->find($userId);
            }
            $oauthModel->link($user['id'], $provider, $providerId);
        }

        if (!$user || $user['status'] !== 'active') { $this->oauthFailed(); }

        session_regenerate_id(true);
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
        $this->redirect($user['role'] === 'artist' ? '/artist/dashboard' : '/');
    }

    private function checkState(): void
    {
        $state = $_GET['state'] ?? '';
        if (!$state || !hash_equals($_SESSION['oauth_state'] ?? '', $state)) {
            $this->oauthFailed();
        }
        unset($_SESSION['oauth_state']);
    }

    private function notConfigured(string $message = 'این روش ورود هنوز توسط مدیر سایت فعال نشده است.'): void
    {
        $_SESSION['form_errors'] = [$message];
        $this->redirect('/login');
    }

    private function oauthFailed(): void
    {
        $_SESSION['form_errors'] = ['ورود با این روش ناموفق بود. دوباره امتحان کن.'];
        $this->redirect('/login');
    }

    private function postJson(string $url, array $fields): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($fields),
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res ?: '', true) ?: [];
    }

    private function getJson(string $url, string $bearerToken): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $bearerToken, 'Accept: application/json'],
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        return json_decode($res ?: '', true) ?: [];
    }
}
