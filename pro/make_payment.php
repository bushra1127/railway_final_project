<?php
require_once 'session.php';
require_once '../vendor/autoload.php'; // If using Composer
// OR manually include: require_once 'path/to/razorpay-php/Razorpay.php';

use Razorpay\Api\Api;

$key_id = 'rzp_test_SeVt7HcMK8Pjxe'; // Replace with your live key ID
$key_secret = 'rzp_test_SeVt7HcMK8Pjxe'; // Replace with your secret (store securely!)

$api = new Api($key_id, $key_secret);

try {
    // Fetch payment details from Razorpay
    $payment_id = $_GET['payment_id'];
    $payment = $api->payment->fetch($payment_id);
    
    // Verify payment signature (important for security)
    $attributes = array(
        'razorpay_payment_id' => $_GET['payment_id'],
        'razorpay_order_id' => $_GET['order_id'],
        'razorpay_signature' => $_GET['signature']
    );
    
    $api->utility->verifyPaymentSignature($attributes);
    
    // Capture payment (if not auto-captured)
    if ($payment->status === 'authorized') {
        $payment->capture(array('amount' => $payment->amount));
    }
    
    // Success - redirect
    header("Location: success.php?payment_id=$payment_id");
} catch (Exception $e) {
    // Verification failed - redirect to failure
    header("Location: failure.php?error=" . urlencode($e->getMessage()));
}
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Railway Ticket - Razorpay Payment</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script> <!-- Razorpay Checkout JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script> <!-- Moment.js for date handling -->
    <!-- Bootstrap CSS for styling (assuming project uses it) -->
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <style>
        .payment-container { max-width: 500px; margin: 50px auto; padding: 20px; }
        .btn-pay { background: #4285f4; color: white; padding: 15px 30px; font-size: 18px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-pay:hover { background: #3367d6; }
        .loading { display: none; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container payment-container">
        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h4><i class="fa fa-credit-card"></i> Pay with Razorpay</h4>
            </div>
            <div class="card-body">
                <h5>Booking Summary</h5>
                <p><strong>Amount:</strong> ₹<?php echo number_format($amount, 2); ?></p>
                <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
                <hr>
                <p class="text-center">
                    <!-- Pay Now Button - Triggers Razorpay fake checkout -->
                    <button id="payButton" class="btn btn-pay btn-lg">
                        <i class="fa fa-lock"></i> Pay Now ₹<?php echo number_format($amount, 2); ?>
                    </button>
                </p>
                <div id="loadingSpinner" class="loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Processing Payment...</span>
                    </div>
                    <p>Processing Payment... Please wait</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Fake Razorpay options (test mode - simulates real checkout)
    var options = {
        "key": "rzp_test_1DpQ1kfHReUDc8", // Test Razorpay Key ID (replace with your test key)
        "amount": <?php echo $amount_paise; ?>, // Amount in paise
        "currency": "INR",
        "name": "Railway Ticket Booking",
        "description": "Pay for your train tickets",
        "image": "../../images/train.jpg", // Optional: train image
        "prefill": {
            "email": "<?php echo $_SESSION['email']; ?>",
            "contact": "9999999999" // Optional
        },
        "theme": {
            "color": "#4285f4"
        },
        "handler": function (response) { // Success handler
            // Simulate 2 seconds processing delay
            document.getElementById('loadingSpinner').style.display = 'block';
            document.getElementById('payButton').disabled = true;
            setTimeout(function() {
                // Redirect to fake handler with payment_id (fake)
                window.location.href = 'razorpay_handler.php?payment_id=' + response.razorpay_payment_id + 
                                     '&order_id=' + response.razorpay_order_id + 
                                     '&signature=' + response.razorpay_signature;
            }, 2000);
        },
        "modal": {
            "ondismiss": function() { // Cancel handler
                alert('Payment cancelled. Redirecting back.');
                window.location.href = 'individual.php?page=pay';
            }
        }
    };

    // Attach Razorpay checkout to button
    var rzp = new Razorpay(options);
    document.getElementById('payButton').onclick = function(e) {
        rzp.open();
        e.preventDefault();
    };
    </script>
</body>
</html>
