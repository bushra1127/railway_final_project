<?php
require_once 'session.php'; // Validate session
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <style> .error-container { max-width: 500px; margin: 50px auto; } </style>
</head>
<body>
    <div class="container error-container">
        <div class="card">
            <div class="card-header bg-danger text-white text-center">
                <h4><i class="fa fa-times-circle"></i> Payment Failed</h4>
            </div>
            <div class="card-body text-center">
                <p>Payment was cancelled or failed. Your booking is not confirmed.</p>
                <a href="make_payment.php" class="btn btn-primary">Try Again</a>
                <a href="individual.php?page=pay" class="btn btn-secondary ml-2">Back to Booking</a>
            </div>
        </div>
    </div>
</body>
</html>
