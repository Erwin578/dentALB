<?php
session_start();
require_once __DIR__ . "/db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit;
}

$shërbimi = trim($_POST["shërbimi"] ?? "");
$data = trim($_POST["data"] ?? "");
$ora = trim($_POST["ora"] ?? "");
$shënime = trim($_POST["shënime"] ?? "");

$allowedServices = [
    "Pastrim profesional",
    "Zbardhim i dhëmbëve",
    "Implant dentar",
    "Konsultë ortodontike",
    "Kontroll i përgjithshëm"
];

$gabim = "";
if (!in_array($shërbimi, $allowedServices, true)) {
    $gabim = "Zgjidh një shërbim të vlefshëm.";
} elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $data) || $data < date("Y-m-d")) {
    $gabim = "Zgjidh një datë të vlefshme.";
} elseif (!preg_match("/^([01]\d|2[0-3]):[0-5]\d$/", $ora) || $ora < "08:00" || $ora > "18:00") {
    $gabim = "Zgjidh një orar nga ora 08:00 deri në 18:00.";
}

if ($gabim) {
    $_SESSION["booking_message"] = $gabim;
    header("Location: dashboard.php");
    exit;
}

$database = dentalb_database();
$existing = $database->prepare("SELECT id FROM appointments WHERE data = :data AND ora = :ora");
$existing->execute(["data" => $data, "ora" => $ora]);
if ($existing->fetch()) {
        $_SESSION["booking_message"] = "Ky orar është rezervuar. Zgjidh një orë tjetër.";
        header("Location: dashboard.php");
        exit;
}

$statement = $database->prepare(
    "INSERT INTO appointments (user_id, shërbimi, data, ora, shënime)
     VALUES (:user_id, :shërbimi, :data, :ora, :shënime)"
);
$statement->execute([
    "user_id" => $_SESSION["user"]["id"],
    "shërbimi" => $shërbimi,
    "data" => $data,
    "ora" => $ora,
    "shënime" => $shënime
]);
$_SESSION["booking_message"] = "Takimi u rezervua me sukses!";
header("Location: dashboard.php");
exit;
