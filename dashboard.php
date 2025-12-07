<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config.php';

$userId = (int) $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT id, title, content, created_at FROM entries WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$userId]);
$entries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dagboek - Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Mijn dagboek</h1>
            <a class="logout" href="logout.php">Uitloggen</a>
        </header>

        <section class="new-entry">
            <h2>Nieuwe notitie</h2>
            <form method="post" action="add_entry.php">
                <label for="title">Titel</label>
                <input id="title" name="title" type="text" maxlength="100" required>

                <label for="content">Beschrijving</label>
                <textarea id="content" name="content" rows="6" required></textarea>

                <button type="submit">Opslaan</button>
            </form>
        </section>

        <section class="entries">
            <h2>Eerdere notities</h2>
            <?php if ($entries): ?>
                <?php foreach ($entries as $entry): ?>
                    <article class="entry">
                        <header>
                            <h3><?= htmlspecialchars($entry['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <time datetime="<?= $entry['created_at']; ?>">
                                <?= date('d-m-Y H:i', strtotime($entry['created_at'])); ?>
                            </time>
                        </header>
                        <p><?= nl2br(htmlspecialchars($entry['content'], ENT_QUOTES, 'UTF-8')); ?></p>
                        <form method="post" action="delete_entry.php">
                            <input type="hidden" name="entry_id" value="<?= (int) $entry['id']; ?>">
                            <button type="submit" class="delete">Verwijderen</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Je hebt nog geen notities opgeslagen.</p>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
