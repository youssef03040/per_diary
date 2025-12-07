<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config.php';

$title = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');

if ($title === '' || $content === '') {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO entries (user_id, title, content) VALUES (?, ?, ?)');
$stmt->execute([(int) $_SESSION['user_id'], $title, $content]);

header('Location: dashboard.php');
exit;
