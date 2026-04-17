<?php
// Real Razorpay verification handler
require_once 'session.php';
require_once '../vendor/autoload.php'; // Razorpay PHP SDK

use Razorpay\Api\Api;

$key_id = 'rzp_test_SeVt7HcMK8Pjxe'; // REPLACE WITH YOUR LIVE KEY ID
$key_secret = 'YOUR_SECRET_KEY_HERE'; // REPLACE WITH YOUR LIVE KEY SECRET (keep secure!)

$api = new Api($key_id, $key_secret);

try {
    $payment_id = $_GET['payment_id'] ?? '';
    if (empty($payment_id)) {
        throw new Exception('No payment_id provided');
    }
    
    // Fetch payment details
    $payment = $api->payment->fetch($payment_id);
    
    // Verify signature if provided
    if (isset($_GET['signature'])) {
        $attributes = [
            'razorpay_payment_id' => $payment_id,
            'razorpay_order_id' => $_GET['order_id'] ?? '',
            'razorpay_signature' => $_GET['signature']
        ];
        $api->utility->verifyPaymentSignature($attributes);
    }
    
    // Check if payment is captured/successful
    if ($payment->status !== 'captured') {
        throw new Exception('Payment not captured. Status: ' . $payment->status);
    }
    
    // Store verified payment_id in session
    $_SESSION['verified_payment_id'] = $payment_id;
    $_SESSION['verified_amount'] = $payment->amount / 100; // Convert paise to rupees
    
    header('Location: success.php?payment_id=' . $payment_id);
    
} catch (Exception $e) {
    $_SESSION['payment_error'] = $e->getMessage();
    header('Location: failure.php?error=' . urlencode($e->getMessage()));
}
exit;
?>

