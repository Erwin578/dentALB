<?php
session_start();
$db = new PDO("mysql:host=localhost;dbname=dentalb;charset=utf8mb4", "root", "");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: index.html");
  exit;
}

$veprimi = $_POST['veprimi'] ?? '';
$email = trim($_POST['email'] ?? '');
$fjalekalimi = $_POST['fjalekalimi'] ?? '';

if ($veprimi === 'signup') {
  $emri = trim($_POST['emri'] ?? '');

  // kontrollo nëse email ekziston
  $stmt = $db->prepare("SELECT id FROM perdoruesit WHERE email = ?");
  $stmt->execute([$email]);
  if ($stmt->fetch()) {
    die("Ky email është i regjistruar tashmë.");
  }

  $hash = password_hash($fjalekalimi, PASSWORD_DEFAULT);
  $stmt = $db->prepare("INSERT INTO perdoruesit (emri, email, fjalekalimi) VALUES (?, ?, ?)");
  $stmt->execute([$emri, $email, $hash]);

  $_SESSION['user_id'] = $db->lastInsertId();
  header("Location: index.php");
  exit;
}

if ($veprimi === 'login') {
  $stmt = $db->prepare("SELECT * FROM perdoruesit WHERE email = ?");
  $stmt->execute([$email]);
  $user = $stmt->fetch();

  if ($user && password_verify($fjalekalimi, $user['fjalekalimi'])) {
    $_SESSION['user_id'] = $user['id'];
    header("Location: index.php");
    exit;
  }
  die("Email ose fjalëkalim i gabuar.");
}