<?php
// Real Razorpay verification handler (full production version)
require_once 'session.php';
require_once '../vendor/autoload.php'; // Razorpay PHP SDK - install via composer require razorpay/razorpay

use Razorpay\Api\Api;

$key_id = 'rzp_test_SeVt7HcMK8Pjxe'; // REPLACE WITH YOUR LIVE KEY ID from Razorpay dashboard
$key_secret = 'YOUR_LIVE_SECRET_KEY_HERE'; // KEEP SECRET! From Razorpay dashboard

$api = new Api($key_id, $key_secret);

try {
    $payment_id = $_GET['payment_id'] ?? '';
    if (empty($payment_id)) {
        throw new Exception('Payment ID missing');
    }
    
    // 1. Fetch and verify payment
    $payment = $api->payment->fetch($payment_id);
    
    // 2. Signature verification (webhook security)
    if (isset($_GET['signature'])) {
        $attributes = array(
            'razorpay_order_id' => $_GET['order_id'] ?? $payment->order_id,
            'razorpay_payment_id' => $payment_id,
            'razorpay_signature' => $_GET['signature']
        );
        $api->utility->verifyPaymentSignature($attributes);
    }
    
    // 3. Check status (must be captured for success)
    if ($payment->status != 'captured') {
        throw new Exception('Payment not completed. Status: ' . $payment->status);
    }
    
    // 4. Set verified session data for success.php
    $_SESSION['verified_payment_id'] = $payment_id;
    $_SESSION['verified_amount'] = $payment->amount / 100; // paise → rupees
    
    header("Location: success.php?payment_id=$payment_id");
    
} catch (Exception $e) {
    error_log("Razorpay verification failed: " . $e->getMessage());
    $_SESSION['payment_error'] = $e->getMessage();
    header("Location: failure.php?error=" . urlencode($e->getMessage()));
}
exit;
?>

