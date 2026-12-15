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
    <title>Hyrja në DentalB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-page">
        <form class="auth-card" action="login.php" method="POST">
            <h1>Hyr në llogari</h1>
            <p class="auth-intro">Hyr për të rezervuar dhe menaxhuar takimet.</p>
            <?php if ($authError !== ""): ?>
                <p class="booking-message"><?= htmlspecialchars($authError) ?></p>
            <?php endif; ?>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required autocomplete="email">

            <label for="password">Fjalëkalimi</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <button class="primary-button" type="submit">Hyr</button>
            <p class="auth-link">Nuk ke llogari? <a href="signup.php">Regjistrohu</a></p>
        </form>
    </main>
    <script src="app.js"></script>
</body>
</html>