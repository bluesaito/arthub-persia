<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Order.php';

class AdminController extends Controller
{
    public function dashboard(): void
    {
        $this->requireRole('admin');
        $db = Database::getConnection();
        $stats = [
            'users'   => $db->query("SELECT COUNT(*) c FROM users")->fetch()['c'],
            'artists' => $db->query("SELECT COUNT(*) c FROM users WHERE role='artist'")->fetch()['c'],
            'orders'  => $db->query("SELECT COUNT(*) c FROM orders")->fetch()['c'],
            'pending' => $db->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch()['c'],
        ];
        $this->view('admin/dashboard', ['stats' => $stats, 'title' => 'پنل ادمین']);
    }

    public function users(): void
    {
        $this->requireRole('admin');
        $users = (new User())->all('created_at DESC');
        $this->view('admin/users', ['users' => $users, 'title' => 'مدیریت کاربران — ادمین']);
    }

    public function updateUserStatus(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $status = $this->input('status');
        if (in_array($status, ['active','suspended','pending'], true)) {
            (new User())->update($id, ['status' => $status]);
            $db = Database::getConnection();
            $stmt = $db->prepare("INSERT INTO admin_logs (admin_id, action, target_type, target_id, note) VALUES (:a,:act,'user',:t,:n)");
            $stmt->execute(['a' => $this->currentUserId(), 'act' => 'update_status', 't' => $id, 'n' => $status]);
            $this->flash('success', 'وضعیت کاربر به‌روزرسانی شد.');
        }
        $this->redirect('/admin/users');
    }

    public function orders(): void
    {
        $this->requireRole('admin');
        $db = Database::getConnection();
        $orders = $db->query(
            "SELECT o.*, uc.full_name AS client_name, ua.full_name AS artist_name
             FROM orders o JOIN users uc ON uc.id=o.client_id JOIN users ua ON ua.id=o.artist_id
             ORDER BY o.created_at DESC"
        )->fetchAll();
        $this->view('admin/orders', ['orders' => $orders, 'statuses' => Order::STATUSES, 'title' => 'مدیریت سفارشات — ادمین']);
    }

    public function forceOrderStatus(int $id): void
    {
        $this->requireRole('admin');
        $this->verifyCsrf();
        $status = $this->input('status');
        if (array_key_exists($status, Order::STATUSES)) {
            (new Order())->changeStatus($id, $status, $this->currentUserId(), 'تغییر توسط ادمین');
            $this->flash('success', 'وضعیت سفارش توسط ادمین تغییر کرد.');
        }
        $this->redirect('/admin/orders');
    }
}
