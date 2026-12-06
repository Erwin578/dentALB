
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$emri = trim($_POST["emri"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefoni = trim($_POST["telefoni"] ?? "");
$password = $_POST["password"] ?? "";

$gabimet = [];

if ($emri === "") {
    $gabimet[] = "Emri është i detyrueshëm.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $gabimet[] = "Email-i nuk është i vlefshëm.";
}

if ($telefoni === "") {
    $gabimet[] = "Numri i telefonit është i detyrueshëm.";
}

if (strlen($password) < 8) {
    $gabimet[] = "Fjalëkalimi duhet të ketë të paktën 8 karaktere.";
}

if (!empty($gabimet)) {
    echo "<h2>Regjistrimi nuk u krye!</h2>";

    foreach ($gabimet as $gabim) {
        echo "<p>" . htmlspecialchars($gabim) . "</p>";
    }

    echo '<a href="index.html">Kthehu te formulari</a>';
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>Urime, regjistrimi u krye!</h1>";
echo "<p>Mirë se erdhe, " . htmlspecialchars($emri) . "!</p>";
echo "<p>Email: " . htmlspecialchars($email) . "</p>";
echo "<p>Numri i telefonit: " . htmlspecialchars($telefoni) . "</p>";

?>
