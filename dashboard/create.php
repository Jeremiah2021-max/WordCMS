<?php
session_start();
require '../dbconfig.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO articles (user_id, title, content, author) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['title'],
        $_POST['content'],
        $_SESSION['username']
    ]);
    header('Location: dashboard.php');
}
?>
<link rel="stylesheet" href="../assets/style.css">
<a class="back-button" href="dashboard.php">← Back to Dashboard</a>

<h2>Create Article</h2>
<form method="post">
    <input name="title" placeholder="Title" required><br>
    <textarea name="content" placeholder="Content" required></textarea><br>
    <button type="submit">Publish</button>
</form>
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>
