<?php
require_once 'session.php'; // Validate user session
require_once '../conn.php'; // DB connection

// Real payment success processing
require_once 'constants.php'; // For genCode, genSeat, connect()

if (!isset($_GET['payment_id']) || !isset($_SESSION['verified_payment_id']) || $_SESSION['verified_payment_id'] !== $_GET['payment_id']) {
    $_SESSION['payment_error'] = 'Invalid or unverified payment';
    header('Location: failure.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$payment_id_razor = $_GET['payment_id'];
$amount = $_SESSION['verified_amount'] ?? $_SESSION['amount'] ?? 0;
$schedule_id = $_SESSION['schedule'] ?? '';
$no = $_SESSION['no'] ?? 1;
$class = $_SESSION['class'] ?? 'second';
$date = date('Y-m-d H:i:s');

if (empty($schedule_id) || $amount <= 0) {
    $_SESSION['payment_error'] = 'Missing booking details';
    header('Location: failure.php');
    exit;
}

$conn = $GLOBALS['conn'] ?? connect(); // Use existing conn or connect()
$ref = 'RAZORPAY_' . $payment_id_razor;

// 1. Insert payment (prepared)
$stmt = $conn->prepare("INSERT INTO payment (passenger_id, schedule_id, amount, ref, date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iisss", $user_id, $schedule_id, $amount, $ref, $date);
if (!$stmt->execute()) {
    error_log("Payment insert failed: " . $stmt->error);
    header('Location: failure.php?error=database');
    exit;
}
$payment_db_id = $conn->insert_id;
$stmt->close();

// 2. Generate ticket details
$code = genCode($schedule_id, $user_id, $class);
$seat = genSeat($schedule_id, $class, $no);

// 3. Insert booked
$stmt = $conn->prepare("INSERT INTO booked (payment_id, schedule_id, user_id, code, class, no, date, seat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iiisssis", $payment_db_id, $schedule_id, $user_id, $code, $class, $no, $date, $seat);
if (!$stmt->execute()) {
    // Rollback payment on failure?
    error_log("Booked insert failed: " . $stmt->error);
    header('Location: failure.php?error=database');
    exit;
}
$stmt->close();

// 4. Success
unset($_SESSION['amount'], $_SESSION['original'], $_SESSION['schedule'], $_SESSION['no'], $_SESSION['class']);
unset($_SESSION['verified_payment_id'], $_SESSION['verified_amount']);
$_SESSION['payment_done'] = true;
$_SESSION['pay_success'] = 'true';
$_SESSION['ticket_code'] = $code; // Optional: for display

// Redirect to paid bookings page
header("Location: individual.php?page=paid");
exit;
?>
<!-- Simple success page fallback (if direct access) -->
<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container text-center mt-5">
        <div class="alert alert-success">
            <h2><i class="fa fa-check-circle"></i> Payment Successful!</h2>
            <p>Redirecting to your bookings...</p>
            <script>window.location = 'individual.php?page=paid';</script>
        </div>
    </div>
</body>
</html>
