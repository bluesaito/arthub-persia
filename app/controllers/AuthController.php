<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/ArtistProfile.php';
require_once ROOT_PATH . '/app/models/LoginAttempt.php';

class AuthController extends Controller
{
    public function showRegister(): void
    {
        $this->view('auth/register', ['title' => 'ثبت‌نام — ArtHub Persia'], 'auth');
    }

    public function register(): void
    {
        $this->verifyCsrf();
        $userModel = new User();

        $fullName = trim($this->input('full_name', ''));
        $username = trim($this->input('username', ''));
        $email    = trim($this->input('email', ''));
        $password = $this->input('password', '');
        $password2 = $this->input('password_confirm', '');
        $role     = $this->input('role', 'client') === 'artist' ? 'artist' : 'client';

        $errors = [];
        if (mb_strlen($fullName) < 3) $errors[] = 'نام کامل باید حداقل ۳ حرف باشد.';
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) $errors[] = 'نام‌کاربری فقط می‌تواند شامل حروف انگلیسی، عدد و _ باشد (۳ تا ۳۰ کاراکتر).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'ایمیل معتبر نیست.';
        if (strlen($password) < PASSWORD_MIN_LENGTH) $errors[] = 'رمز عبور باید حداقل ' . PASSWORD_MIN_LENGTH . ' کاراکتر باشد.';
        if ($password !== $password2) $errors[] = 'تکرار رمز عبور مطابقت ندارد.';
        if ($userModel->emailExists($email)) $errors[] = 'این ایمیل قبلاً ثبت شده است.';
        if ($userModel->usernameExists($username)) $errors[] = 'این نام‌کاربری قبلاً گرفته شده است.';

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['old_input'] = ['full_name' => $fullName, 'username' => $username, 'email' => $email, 'role' => $role];
            $this->redirect('/register');
        }

        $userId = $userModel->register([
            'role'          => $role,
            'full_name'     => $fullName,
            'username'      => $username,
            'email'         => $email,
            'password_hash' => $password, // در متد register هش می‌شود
        ]);

        if ($role === 'artist') {
            (new ArtistProfile())->createDefault($userId);
        }

        session_regenerate_id(true); // جلوگیری از Session Fixation
        $_SESSION['user_id']   = $userId;
        $_SESSION['user_role'] = $role;
        $_SESSION['user_name'] = $fullName;

        $this->flash('success', 'ثبت‌نام با موفقیت انجام شد. خوش آمدید!');
        $this->redirect($role === 'artist' ? '/artist/dashboard' : '/');
    }

    public function showLogin(): void
    {
        $this->view('auth/login', ['title' => 'ورود — ArtHub Persia'], 'auth');
    }

    public function login(): void
    {
        $this->verifyCsrf();
        $userModel = new User();
        $attemptModel = new LoginAttempt();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        // ---- محافظت در برابر حمله‌ی Brute-force ----
        if ($attemptModel->recentFailedCount($ip) >= LoginAttempt::MAX_ATTEMPTS) {
            $_SESSION['form_errors'] = ['تعداد تلاش‌های ناموفق زیاد بوده. لطفاً ' . LoginAttempt::WINDOW_MINUTES . ' دقیقه دیگر دوباره امتحان کنید.'];
            $this->redirect('/login');
        }

        $identifier = trim($this->input('identifier', ''));
        $password   = $this->input('password', '');

        $user = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $userModel->findByEmail($identifier)
            : $userModel->findByUsername($identifier);

        if (!$user || !$userModel->verifyPassword($password, $user['password_hash'])) {
            $attemptModel->recordFailure($ip, $identifier);
            $_SESSION['form_errors'] = ['ایمیل/نام‌کاربری یا رمز عبور اشتباه است.'];
            $this->redirect('/login');
        }

        if ($user['status'] !== 'active') {
            $_SESSION['form_errors'] = ['حساب کاربری شما مسدود یا در انتظار تأیید است.'];
            $this->redirect('/login');
        }

        $attemptModel->clearFor($ip);
        session_regenerate_id(true); // جلوگیری از Session Fixation
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
        $userModel->updateLastLogin($user['id']);

        $this->flash('success', 'خوش آمدید، ' . $user['full_name'] . '!');

        $redirectMap = ['admin' => '/admin', 'artist' => '/artist/dashboard', 'client' => '/'];
        $this->redirect($redirectMap[$user['role']] ?? '/');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->redirect('/');
    }
}
