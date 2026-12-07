<?php
session_start();

if (!isset($_SESSION["username"])) {
header("Location: login/login.php");
exit;
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
header("Location: book.php");
exit;
}

$fields = [
"name", "phone", "date", "venue",
"package", "style", "payment"
];

foreach ($fields as $field) {
if (empty($_POST[$field])) {
die("Please complete all required fields.");
}
}

if (!preg_match("/^[0-9]{10}$/", $_POST["phone"])) {
die("Please enter a valid 10 digit phone number.");
}

$booking = [
"username" => $_SESSION["username"],
"name" => trim($_POST["name"]),
"phone" => $_POST["phone"],
"date" => $_POST["date"],
"venue" => $_POST["venue"],
"package" => $_POST["package"],
"style" => $_POST["style"],
"payment" => $_POST["payment"],
"requirements" => trim($_POST["requirements"] ?? "")
];

$file = "data/bookings.json";
$bookings = json_decode(file_get_contents($file), true);

if (!is_array($bookings)) {
$bookings = [];
}

$bookings[] = $booking;

file_put_contents($file, json_encode($bookings, JSON_PRETTY_PRINT));

header("Location: confirmation.php");
exit;
?>
