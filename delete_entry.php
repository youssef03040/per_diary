<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config.php';

$entryId = isset($_POST['entry_id']) ? (int) $_POST['entry_id'] : 0;

if ($entryId > 0) {
    $stmt = $pdo->prepare('DELETE FROM entries WHERE id = ? AND user_id = ?');
    $stmt->execute([$entryId, (int) $_SESSION['user_id']]);
}

header('Location: dashboard.php');
exit;
