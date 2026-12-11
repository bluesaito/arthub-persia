<?php
/**
 * کنترلر پایه — تمام کنترلرها از این کلاس ارث‌بری می‌کنند
 */
abstract class Controller
{
    protected function view(string $viewPath, array $data = [], string $layout = 'main'): void
    {
        extract($data);
        $viewFile = ROOT_PATH . "/app/views/{$viewPath}.php";
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View یافت نشد: {$viewPath}");
        }

        // خروجی view داخل بافر گرفته می‌شود تا در layout قرار بگیرد
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout) {
            $layoutFile = ROOT_PATH . "/app/views/layouts/{$layout}.php";
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    protected function input(string $key, $default = null)
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->flash('error', 'برای دسترسی به این صفحه ابتدا وارد شوید.');
            $this->redirect('/login');
        }
    }

    protected function requireRole(string $role): void
    {
        $this->requireAuth();
        if (($_SESSION['user_role'] ?? '') !== $role) {
            http_response_code(403);
            $this->view('errors/403', [], 'main');
            exit;
        }
    }

    protected function currentUserId(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    protected function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(419);
            die('نشست شما منقضی شده. صفحه را رفرش کرده و دوباره تلاش کنید.');
        }
    }

    protected function csrfField(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    }
}
