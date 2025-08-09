<?php
session_start();
require 'dbconfig.php';

if (isset($_SESSION['user_id'], $_POST['article_id'])) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO loves (user_id, article_id) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['article_id']]);
}

header('Location: index.php');
?>
<link rel="stylesheet" href="assets/style.css">
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>

