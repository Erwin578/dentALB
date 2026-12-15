<?php
session_start();
require_once __DIR__ . "/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: signup.php");
    exit;
}

$emri = trim($_POST["emri"] ?? "");
$email = strtolower(trim($_POST["email"] ?? ""));
$telefoni = trim($_POST["telefoni"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";
$gabimet = [];

if ($emri === "") $gabimet[] = "Emri është i detyrueshëm.";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $gabimet[] = "Email-i nuk është i vlefshëm.";
if ($telefoni === "") $gabimet[] = "Numri i telefonit është i detyrueshëm.";
if (strlen($password) < 8) $gabimet[] = "Fjalëkalimi duhet të ketë të paktën 8 karaktere.";
if ($password !== $confirmPassword) $gabimet[] = "Fjalëkalimet nuk përputhen.";

$database = dentalb_database();
$existingUser = $database->prepare("SELECT id FROM users WHERE email = :email");
$existingUser->execute(["email" => $email]);
if ($existingUser->fetch()) {
    $gabimet[] = "Ekziston një llogari me këtë email.";
}

if ($gabimet) {
    $_SESSION["auth_error"] = implode(" ", $gabimet);
    header("Location: signup.php");
    exit;
}

$statement = $database->prepare(
    "INSERT INTO users (emri, email, telefoni, password) VALUES (:emri, :email, :telefoni, :password)"
);
$statement->execute([
    "emri" => $emri,
    "email" => $email,
    "telefoni" => $telefoni,
    "password" => password_hash($password, PASSWORD_DEFAULT)
]);
$userId = (int) $database->lastInsertId();

$_SESSION["user"] = [
    "id" => $userId,
    "emri" => $emri,
    "email" => $email
];

header("Location: dashboard.php");
exit;
