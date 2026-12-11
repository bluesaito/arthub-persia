<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/MessageThread.php';
require_once ROOT_PATH . '/app/models/User.php';

class MessageController extends Controller
{
    public function inbox(): void
    {
        $this->requireAuth();
        $threads = (new MessageThread())->forUser($this->currentUserId());
        $this->view('messages/inbox', ['threads' => $threads, 'title' => 'پیام‌ها']);
    }

    public function thread(int $userId): void
    {
        $this->requireAuth();
        $uid = $this->currentUserId();
        $threadModel = new MessageThread();
        $convId = $threadModel->findOrCreate($uid, $userId);
        $messages = $threadModel->messagesFor($convId);
        $otherUser = (new User())->find($userId);

        $this->view('messages/thread', [
            'messages' => $messages, 'otherUser' => $otherUser, 'convId' => $convId,
            'otherUserId' => $userId, 'title' => 'گفتگو با ' . ($otherUser['full_name'] ?? ''),
        ]);
    }

    public function send(int $userId): void
    {
        $this->requireAuth();
        $this->verifyCsrf();
        $uid = $this->currentUserId();
        $body = trim($this->input('body', ''));
        $attachmentPath = null;

        if (!empty($_FILES['attachment']['name'])) {
            $attachmentPath = $this->handleWatermarkedUpload($uid);
            if ($attachmentPath === null) {
                $_SESSION['form_errors'] = ['تصویر انتخاب‌شده معتبر نیست (jpg, png, webp تا ۸ مگابایت).'];
                $this->redirect('/messages/' . $userId);
            }
        }

        if ($body !== '' || $attachmentPath !== null) {
            $threadModel = new MessageThread();
            $convId = $threadModel->findOrCreate($uid, $userId);
            $threadModel->sendMessage($convId, $uid, $body, $attachmentPath);
        }
        $this->redirect('/messages/' . $userId);
    }

    /**
     * فایل رو دریافت، اعتبارسنجی و روی یه نسخه‌ی واترمارک‌دار ذخیره می‌کنه —
     * نسخه‌ی اصلی/تمیز هیچ‌وقت ذخیره نمی‌شه، فقط پیش‌نمایش با واترمارک.
     * تحویل فایل نهایی و تمیز، فقط بعد از تکمیل سفارش و از طریق «فایل‌های تحویلی» انجام می‌شه.
     */
    private function handleWatermarkedUpload(int $uid): ?string
    {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
        $tmpPath = $_FILES['attachment']['tmp_name'];

        if (!in_array($ext, $allowed, true)) return null;
        if ($_FILES['attachment']['size'] > 8 * 1024 * 1024) return null;
        if (!is_uploaded_file($tmpPath) || @getimagesize($tmpPath) === false) return null;

        $dir = UPLOAD_PATH . '/chat';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $filename = 'c_' . $uid . '_' . uniqid() . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
        $destPath = $dir . '/' . $filename;

        if (!$this->applyWatermark($tmpPath, $ext, $destPath)) return null;
        return UPLOAD_URL . '/chat/' . $filename;
    }

    private function applyWatermark(string $srcPath, string $ext, string $destPath): bool
    {
        if (!function_exists('imagecreatetruecolor')) return false; // GD نصب نیست

        $img = match ($ext) {
            'png'  => @imagecreatefrompng($srcPath),
            'webp' => @imagecreatefromwebp($srcPath),
            default => @imagecreatefromjpeg($srcPath),
        };
        if (!$img) return false;

        $w = imagesx($img);
        $h = imagesy($img);
        $overlayColor = imagecolorallocatealpha($img, 255, 255, 255, 75); // نیمه‌شفاف
        $text = 'ArtHub Persia · PREVIEW';
        $font = 4; // فونت داخلی GD
        $textW = imagefontwidth($font) * strlen($text);
        $textH = imagefontheight($font);

        for ($y = 10; $y < $h; $y += $textH + 36) {
            for ($x = -$textW; $x < $w; $x += $textW + 50) {
                imagestring($img, $font, $x, $y, $text, $overlayColor);
            }
        }

        $ok = match ($ext) {
            'png'   => imagepng($img, $destPath),
            'webp'  => imagewebp($img, $destPath, 85),
            default => imagejpeg($img, $destPath, 85),
        };
        imagedestroy($img);
        return (bool) $ok;
    }
}
