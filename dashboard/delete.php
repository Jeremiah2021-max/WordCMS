<?php
session_start();
require '../dbconfig.php';

$id = $_GET['id'] ?? null;
if (!$id) die("Missing article ID.");

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article || ($_SESSION['user_id'] != $article['user_id'] && $_SESSION['role'] !== 'admin')) {
    die("Access denied.");
}

$pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
header('Location: dashboard.php');
?>
<link rel="stylesheet" href="../assets/style.css">
<p><a href="dashboard.php">← Back to Dashboard</a></p>
