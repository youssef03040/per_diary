<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($email === '' || $password === '' || $passwordConfirm === '') {
        $error = 'Alle velden zijn verplicht.';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Wachtwoorden komen niet overeen.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Dit e-mailadres is al geregistreerd.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
            $insert->execute([$email, $hash]);
            $success = 'Account aangemaakt. Je kunt nu <a href="index.php">inloggen</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dagboek - Registreren</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Registreren</h1>
        <form method="post">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" required>

            <label for="password">Wachtwoord</label>
            <input id="password" name="password" type="password" required>

            <label for="password_confirm">Bevestig wachtwoord</label>
            <input id="password_confirm" name="password_confirm" type="password" required>

            <?php if ($error !== ''): ?>
                <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <?php if ($success !== ''): ?>
                <p class="success"><?= $success; ?></p>
            <?php endif; ?>

            <button type="submit">Registreren</button>
        </form>
        <p>Heb je al een account? <a href="index.php">Inloggen</a></p>
    </div>
</body>
</html>
