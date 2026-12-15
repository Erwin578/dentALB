<?php
session_start();
require_once __DIR__ . "/db.php";
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["user"];
$database = dentalb_database();
$statement = $database->prepare(
    "SELECT shërbimi, data, ora, shënime, created_at
     FROM appointments
     WHERE user_id = :user_id
     ORDER BY data DESC, ora DESC"
);
$statement->execute(["user_id" => $user["id"]]);
$myAppointments = $statement->fetchAll();
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezervimet - DentalB</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="booking-page">
        <nav>
            <h1 id="header">Dental<span class="fundi">B</span></h1>
            <details class="mobile-menu">
                <summary aria-label="Hap menunë">🦷</summary>
                <ul>
                    <li><a href="index.html">Kryefaqja</a></li>
                    <li><a href="logout.php">Dil</a></li>
                </ul>
            </details>
            <ul class="menu">
                <li><a href="index.html">Kryefaqja</a></li>
                <li><a href="logout.php">Dil</a></li>
            </ul>
        </nav>

        <section class="booking-header">
            <span class="section-kicker">Zona ime</span>
            <h1>Përshëndetje, <?= htmlspecialchars($user["emri"]) ?>!</h1>
            <p>Rezervo një takim të ri ose kontrollo rezervimet e tua.</p>
        </section>

        <?php if (!empty($_SESSION["booking_message"])): ?>
            <p class="booking-message"><?= htmlspecialchars($_SESSION["booking_message"]) ?></p>
            <?php unset($_SESSION["booking_message"]); ?>
        <?php endif; ?>

        <section class="booking-layout">
            <form class="booking-card" action="rezervo.php" method="POST">
                <h2>Rezervo takimin tuaj</h2>

                <label for="shërbimi">Shërbimi</label>
                <select id="shërbimi" name="shërbimi" required>
                    <option value="">Zgjidh shërbimin</option>
                    <option>Pastrim profesional</option>
                    <option>Zbardhim i dhëmbëve</option>
                    <option>Implant dentar</option>
                    <option>Konsultë ortodontike</option>
                    <option>Kontroll i përgjithshëm</option>
                </select>

                <label for="data">Data</label>
                <input type="date" id="data" name="data" required min="<?= date("Y-m-d") ?>">

                <label for="ora">Ora</label>
                <input type="time" id="ora" name="ora" required min="08:00" max="18:00">

                <label for="shënime">Shënime</label>
                <textarea id="shënime" name="shënime" rows="4" placeholder="Përshkruaj veçoritë e nevojës..."></textarea>

                <button class="primary-button" type="submit">Konfirmo rezervimin</button>
            </form>

            <aside class="appointments-card">
                <h2>Takimet e mia</h2>
                <?php if (!$myAppointments): ?>
                    <p class="empty-appointments">Nuk keni ende rezervime.</p>
                <?php else: ?>
                    <?php foreach ($myAppointments as $appointment): ?>
                        <article class="appointment-item">
                            <strong><?= htmlspecialchars($appointment["shërbimi"]) ?></strong>
                            <span><?= htmlspecialchars($appointment["data"]) ?> - <?= htmlspecialchars($appointment["ora"]) ?></span>
                            <?php if (!empty($appointment["shënime"])): ?>
                                <p><?= htmlspecialchars($appointment["shënime"]) ?></p>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </aside>
        </section>
    </main>
    <script src="app.js"></script>
</body>
</html>
