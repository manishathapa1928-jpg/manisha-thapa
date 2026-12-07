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
<title>Book Decoration</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h2>Wedding Decor</h2>
<nav>
<a href="index.php">Home</a>
<a href="login/logout.php">Logout</a>
</nav>
</header>

<div class="form-box booking">
<h2>Book Your Decoration</h2>

<p>Welcome,
<?php echo htmlspecialchars($_SESSION["username"]); ?>
</p>

<form action="save_booking.php" method="post">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Phone Number</label>
<input type="tel" name="phone"
pattern="[0-9]{10}"
placeholder="10 digit phone number" required>

<label>Wedding Date</label>
<input type="date" name="date" required>

<label>Wedding Venue</label>
<select name="venue" required>
<option value="">Select Venue</option>
<option>Hotel</option>
<option>Home</option>
<option>Garden</option>
<option>Banquet Hall</option>
</select>

<label>Decoration Package</label>
<select name="package" required>
<option value="">Select Package</option>
<option>Basic - Rs. 25,000</option>
<option>Standard - Rs. 50,000</option>
<option>Premium - Rs. 1,00,000</option>
</select>

<label>Decoration Style</label>
<select name="style" required>
<option value="">Select Style</option>
<option>Traditional</option>
<option>Modern</option>
<option>Floral</option>
<option>Royal</option>
</select>

<label>Payment Method</label>
<select name="payment" required>
<option value="">Select Payment</option>
<option>Cash</option>
<option>Bank Transfer</option>
<option>Digital Wallet</option>
</select>

<label>Additional Requirements</label>
<textarea name="requirements"
placeholder="Enter your requirements"></textarea>

<button type="submit">Confirm Booking</button>

</form>
</div>

</body>
</html>