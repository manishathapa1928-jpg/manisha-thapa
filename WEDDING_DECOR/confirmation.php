<?php
session_start();

if (!isset($_SESSION["username"])) {
header("Location: login/login.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Confirmation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-box">
<h2>Booking Successful!</h2>

<p>Thank you for choosing Wedding Decor.</p>

<p>Your decoration booking has been received.</p>

<a class="btn" href="index.php">Return to Home</a>
</div>

</body>
</html>
