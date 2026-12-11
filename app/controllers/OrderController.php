<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/models/ArtistProfile.php';
require_once ROOT_PATH . '/app/models/User.php';

class OrderController extends Controller
{
    public function myOrders(): void
    {
        $this->requireAuth();
        $uid = $this->currentUserId();
        $orderModel = new Order();
        $orders = $_SESSION['user_role'] === 'artist' ? $orderModel->forArtist($uid) : $orderModel->forClient($uid);

        $this->view('order/list', [
            'orders' => $orders, 'statuses' => Order::STATUSES,
            'title' => 'سفارش‌های من — ArtHub Persia',
        ]);
    }

    public function newOrderForm(int $artistId): void
    {
        $this->requireRole('client');
        $artist = (new ArtistProfile())->findByUserId($artistId);
        if (!$artist || $artist['commission_status'] === 'closed') {
            $this->flash('error', 'این آرتیست در حال حاضر کمیسیون باز ندارد.');
            $this->redirect('/artist/' . $artistId);
        }
        $user = (new User())->find($artistId);
        $this->view('order/new', ['artist' => $artist, 'user' => $user, 'title' => 'ثبت سفارش جدید']);
    }

    public function createOrder(int $artistId): void
    {
        $this->requireRole('client');
        $this->verifyCsrf();

        $orderModel = new Order();
        $orderId = $orderModel->insert([
            'client_id'   => $this->currentUserId(),
            'artist_id'   => $artistId,
            'title'       => trim($this->input('title', '')),
            'description' => trim($this->input('description', '')),
            'reference_note' => trim($this->input('reference_note', '')),
            'price'       => $this->input('price', 0),
            'deadline_at' => $this->input('deadline_at') ?: null,
            'status'      => 'pending',
        ]);
        $orderModel->changeStatus($orderId, 'pending', $this->currentUserId(), 'ثبت سفارش توسط مشتری');

        $this->flash('success', 'سفارش شما ثبت شد و در انتظار تأیید آرتیست است.');
        $this->redirect('/order/' . $orderId);
    }

    public function show(int $id): void
    {
        $this->requireAuth();
        $orderModel = new Order();
        $order = $orderModel->find($id);
        if (!$order) { http_response_code(404); $this->view('errors/404', [], null); return; }

        $uid = $this->currentUserId();
        if ((int)$order['client_id'] !== $uid && (int)$order['artist_id'] !== $uid && $_SESSION['user_role'] !== 'admin') {
            http_response_code(403); $this->view('errors/403', [], null); return;
        }

        $this->view('order/show', [
            'order' => $order, 'statuses' => Order::STATUSES,
            'isArtist' => (int)$order['artist_id'] === $uid,
            'title' => $order['title'] . ' — سفارش',
        ]);
    }

    public function updateStatus(int $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();
        $orderModel = new Order();
        $order = $orderModel->find($id);
        $uid = $this->currentUserId();

        if (!$order || ((int)$order['artist_id'] !== $uid && (int)$order['client_id'] !== $uid)) {
            http_response_code(403); return;
        }

        $newStatus = $this->input('status');
        if (!array_key_exists($newStatus, Order::STATUSES)) {
            $this->flash('error', 'وضعیت نامعتبر است.');
            $this->redirect('/order/' . $id);
        }

        // هر نقش فقط اجازه‌ی تغییر به وضعیت‌های مربوط به خودش رو داره —
        // مثلاً مشتری نمی‌تونه بدون تأیید آرتیست، سفارش رو «تکمیل‌شده» یا «تحویل‌شده» بزنه
        $allowedByRole = [
            'artist' => ['accepted', 'in_progress', 'revision', 'delivered', 'rejected', 'cancelled'],
            'client' => ['completed', 'cancelled'],
        ];
        $role = (int) $order['artist_id'] === $uid ? 'artist' : 'client';
        if (!in_array($newStatus, $allowedByRole[$role], true)) {
            $this->flash('error', 'شما اجازه‌ی تغییر سفارش به این وضعیت را ندارید.');
            $this->redirect('/order/' . $id);
        }

        $orderModel->changeStatus($id, $newStatus, $uid, $this->input('note'));
        $this->flash('success', 'وضعیت سفارش به‌روزرسانی شد.');
        $this->redirect('/order/' . $id);
    }
}
