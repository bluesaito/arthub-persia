<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/Review.php';
require_once ROOT_PATH . '/app/models/Order.php';

class ReviewController extends Controller
{
    public function store(int $id): void
    {
        $this->requireRole('client');
        $this->verifyCsrf();
        $uid = $this->currentUserId();

        $orderModel = new Order();
        $order = $orderModel->find($id);
        if (!$order || (int)$order['client_id'] !== $uid) { http_response_code(403); return; }
        if ($order['status'] !== 'completed') {
            $this->flash('error', 'فقط بعد از تکمیل سفارش می‌توانید نظر ثبت کنید.');
            $this->redirect('/order/' . $id);
        }

        $rating = max(1, min(5, (int)$this->input('rating', 5)));
        (new Review())->create([
            'order_id'  => $id,
            'client_id' => $uid,
            'artist_id' => $order['artist_id'],
            'rating'    => $rating,
            'comment'   => trim($this->input('comment', '')),
        ]);

        $this->flash('success', 'نظر شما ثبت شد. سپاسگزاریم!');
        $this->redirect('/order/' . $id);
    }
}
