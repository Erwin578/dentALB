<?php
session_start();
$authError = $_SESSION["auth_error"] ?? "";
unset($_SESSION["auth_error"]);
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Regjistrimi në DentalB</title>
</head>
<body>
    <main class="auth-page">
        <form class="auth-card" action="regjistrohu.php" method="POST">
            <h1>Krijo llogari</h1>
            <p class="auth-intro">Regjistrohu për të rezervuar takimet tuaja.</p>
            <?php if ($authError !== ""): ?>
                <p class="booking-message"><?= htmlspecialchars($authError) ?></p>
            <?php endif; ?>

            <label for="emri">Emri</label>
            <input type="text" id="emri" name="emri" required autocomplete="name">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autocomplete="email">

            <label for="telefoni">Telefon</label>
            <input type="tel" id="telefoni" name="telefoni" required autocomplete="tel">

            <label for="password">Fjalëkalimi</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">

            <label for="confirm_password">Konfirmo fjalëkalimin</label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password">

            <button class="primary-button" type="submit">Regjistrohu</button>
            <p class="auth-link">Ke llogari? <a href="login.php">Hyr këtu</a></p>
        </form>
    </main>
    <script src="app.js"></script>
</body>
</html>