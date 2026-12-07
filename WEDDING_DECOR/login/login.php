<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
$file = __DIR__ . "/../data/users.json";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = trim($_POST["username"]);
$password = $_POST["password"];

$users = json_decode(file_get_contents($file), true);

if (is_array($users)) {
foreach ($users as $user) {
if (
strtolower($user["username"]) == strtolower($username) &&
password_verify($password, $user["password"])
) {
session_regenerate_id(true);
$_SESSION["username"] = $user["username"];

header("Location: ../book.php");
exit;
}
}
}

$error = "Invalid username or password.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Wedding Decor</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-box">
<h2>Login</h2>

<p class="error">
<?php echo htmlspecialchars($error); ?>
</p>

<form method="post">
<input type="text" name="username"
placeholder="Enter Username" required>

<input type="password" name="password"
placeholder="Enter Password" required>

<button type="submit">Login</button>
</form>

<p>New user?
<a href="register.php">Create Account</a>
</p>

<a href="../index.php">Back to Home</a>
</div>

</body>
</html>
