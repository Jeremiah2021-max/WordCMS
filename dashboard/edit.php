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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ? WHERE id = ?");
    $stmt->execute([$_POST['title'], $_POST['content'], $id]);
    header('Location: dashboard.php');
}
?>
<link rel="stylesheet" href="../assets/style.css">
<p><a href="dashboard.php">← Back to Dashboard</a></p>

<h2>Edit Article</h2>
<form method="post">
    <input name="title" value="<?= htmlspecialchars($article['title']) ?>" required><br>
    <textarea name="content" required><?= htmlspecialchars($article['content']) ?></textarea><br>
    <button type="submit">Update</button>
</form>
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>
