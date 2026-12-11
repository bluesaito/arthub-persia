<?php
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/models/Order.php';
require_once ROOT_PATH . '/app/models/Payment.php';

/**
 * اتصال به درگاه پرداخت زرین‌پال (ZarinPal)
 * مستندات رسمی: https://www.zarinpal.com/docs/paymentGateway/
 *
 * ⚠️ فعلاً روی حالت Sandbox (تست) تنظیم شده — هیچ پول واقعی جابه‌جا نمی‌شود
 * و نیازی به کد پذیرندگی واقعی نیست. برای رفتن به حالت واقعی،
 * فقط تنظیمات بالای config/config.php را عوض کن؛ هیچ‌جای دیگر کد
 * لازم نیست دست بخورد.
 */
class PaymentController extends Controller
{
    private function apiBase(): string
    {
        return ZARINPAL_SANDBOX ? 'https://sandbox.zarinpal.com' : 'https://payment.zarinpal.com';
    }

    private function startPayBase(): string
    {
        return ZARINPAL_SANDBOX
            ? 'https://sandbox.zarinpal.com/pg/StartPay/'
            : 'https://payment.zarinpal.com/pg/StartPay/';
    }

    /** شروع پرداخت — مشتری را به صفحه‌ی پرداخت زرین‌پال هدایت می‌کند */
    public function initiate(int $orderId): void
    {
        $this->requireRole('client');
        $this->verifyCsrf();
        $orderModel = new Order();
        $order = $orderModel->find($orderId);

        if (!$order || (int) $order['client_id'] !== $this->currentUserId()) {
            http_response_code(403);
            $this->view('errors/403', [], 'main');
            return;
        }

        if (($order['payment_status'] ?? 'unpaid') === 'paid') {
            $this->flash('success', 'این سفارش قبلاً پرداخت شده است.');
            $this->redirect('/order/' . $orderId);
        }

        // قیمت سایت به تومان ذخیره می‌شود؛ زرین‌پال مبلغ را به ریال می‌خواهد
        $amountRial = (int) round(((float) $order['price']) * 10);

        $result = $this->callZarinPal('/pg/v4/payment/request.json', [
            'merchant_id'  => ZARINPAL_MERCHANT_ID,
            'amount'       => $amountRial,
            'callback_url' => ZARINPAL_CALLBACK_URL,
            'description'  => 'پرداخت سفارش #' . $orderId . ' — ' . $order['title'],
        ]);

        $authority = $result['data']['authority'] ?? null;
        if (!$authority) {
            $message = $result['errors']['message'] ?? 'اتصال به درگاه پرداخت ناموفق بود.';
            $this->flash('error', $message);
            $this->redirect('/order/' . $orderId);
        }

        (new Payment())->insert([
            'order_id'    => $orderId,
            'authority'   => $authority,
            'amount_rial' => $amountRial,
            'status'      => 'pending',
        ]);

        header('Location: ' . $this->startPayBase() . $authority);
        exit;
    }

    /** بازگشت از درگاه بعد از پرداخت (چه موفق چه ناموفق) */
    public function callback(): void
    {
        $this->requireAuth();
        $authority = $_GET['Authority'] ?? '';
        $status    = $_GET['Status'] ?? '';

        $paymentModel = new Payment();
        $payment = $paymentModel->findByAuthority($authority);

        if (!$payment) {
            $this->flash('error', 'تراکنش مربوطه یافت نشد.');
            $this->redirect('/orders');
        }

        if ($status !== 'OK') {
            $paymentModel->update($payment['id'], ['status' => 'failed']);
            $this->flash('error', 'پرداخت توسط شما لغو شد یا ناموفق بود.');
            $this->redirect('/order/' . $payment['order_id']);
        }

        $result = $this->callZarinPal('/pg/v4/payment/verify.json', [
            'merchant_id' => ZARINPAL_MERCHANT_ID,
            'amount'      => $payment['amount_rial'],
            'authority'   => $authority,
        ]);

        $code = $result['data']['code'] ?? null;
        if ($code === 100 || $code === 101) { // 100 = تأیید موفق، 101 = قبلاً تأیید شده
            $refId = $result['data']['ref_id'] ?? null;
            $paymentModel->update($payment['id'], ['status' => 'paid', 'ref_id' => $refId]);
            (new Order())->update($payment['order_id'], ['payment_status' => 'paid']);
            $this->flash('success', 'پرداخت با موفقیت انجام شد. کد پیگیری: ' . $refId);
        } else {
            $paymentModel->update($payment['id'], ['status' => 'failed']);
            $message = $result['errors']['message'] ?? 'پرداخت تأیید نشد.';
            $this->flash('error', $message);
        }

        $this->redirect('/order/' . $payment['order_id']);
    }

    private function callZarinPal(string $path, array $payload): array
    {
        $ch = curl_init($this->apiBase() . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15,
        ]);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return ['errors' => ['message' => 'خطای اتصال به درگاه: ' . $curlError]];
        }
        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : ['errors' => ['message' => 'پاسخ نامعتبر از درگاه پرداخت']];
    }
}
