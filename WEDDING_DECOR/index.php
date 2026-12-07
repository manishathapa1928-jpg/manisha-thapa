<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Wedding Decor</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h2>Wedding Decor</h2>
<nav>
<a href="index.php">Home</a>
<a href="#services">Services</a>

<?php if (isset($_SESSION['username'])) { ?>
<a href="book.php">Book Now</a>
<a href="login/logout.php">Logout</a>
<?php } else { ?>
<a href="login/login.php">Login</a>
<a href="login/register.php">Register</a>
<?php } ?>
</nav>
</header>

<section class="hero">
<h1>Make Your Wedding Beautiful</h1>
<p>We turn your wedding dreams into beautiful memories.</p>
<a class="btn" href="login/login.php">Book Your Decoration</a>
</section>

<section id="services">
<h2>Our Decoration Services</h2>

<div class="services">
<div class="card">
<h3>Wedding Stage</h3>
<p>Beautiful stage decoration for your special day.</p>
</div>

<div class="card">
<h3>Floral Decoration</h3>
<p>Fresh flowers and elegant wedding arrangements.</p>
</div>

<div class="card">
<h3>Entrance Decoration</h3>
<p>Make a beautiful first impression on your guests.</p>
</div>
</div>
</section>

<footer>
<p>© 2026 Wedding Decor | All Rights Reserved</p>
</footer>

</body>
</html>
