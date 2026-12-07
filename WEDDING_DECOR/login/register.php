<?php
session_start();

$file = __DIR__ . "/../data/users.json";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$username = trim($_POST["username"]);
$password = $_POST["password"];

if (!file_exists($file)) {
$error = "users.json file not found.";
} else {

$users = json_decode(file_get_contents($file), true);

if (!is_array($users)) {
$error = "Invalid users.json file.";
} else {

$exists = false;

foreach ($users as $user) {
if (strtolower($user["username"]) == strtolower($username)) {
$exists = true;
break;
}
}

if ($exists) {
$error = "Username already exists.";
} else {

$users[] = [
"username" => $username,
"password" => password_hash($password, PASSWORD_DEFAULT)
];

$saved = file_put_contents(
$file,
json_encode($users, JSON_PRETTY_PRINT),
LOCK_EX
);

if ($saved !== false) {
header("Location: login.php");
exit;
} else {
$error = "Unable to save account. Check folder permissions.";
}
}
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Account</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="form-box">
<h2>Create Account</h2>

<p class="error">
<?php echo htmlspecialchars($error); ?>
</p>

<form method="post" action="register.php">

<input type="text" name="username"
placeholder="Enter Username" required>

<input type="password" name="password"
placeholder="Enter Password" required>

<button type="submit">Register</button>

</form>

<p>Already registered?
<a href="login.php">Login</a>
</p>

<a href="../index.php">Back to Home</a>
</div>

</body>
</html>
