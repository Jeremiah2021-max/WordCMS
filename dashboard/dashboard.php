<?php
session_start();
require '../dbconfig.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Admin sees all articles, users see only their own
if ($_SESSION['role'] === 'admin') {
    $stmt = $pdo->query("SELECT a.*, u.username FROM articles a JOIN users u ON a.user_id = u.id ORDER BY created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
}

$articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - WordCMS</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <header class="nav">
        <div><a href="../index.php"><strong>📰 WordCMS</strong></a></div>
        <div>
            <span>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></span> |
            <a href="settings.php" style="margin-left: 15px;">⚙️</a>

        </div>
    </header>

    <h1>Your Dashboard</h1>

    <a class="back-button" href="../index.php">← Back to Public Articles</a>
    <a class="back-button" href="create.php" style="background-color: #28a745; margin-left: 10px;">+ Create Article</a>

    <?php if (count($articles) === 0): ?>
        <p>You haven’t written any articles yet.</p>
    <?php endif; ?>

    <div class="article-grid">
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <h2><?= htmlspecialchars($article['title']) ?></h2>
                <p class="meta">
                    <?= ($_SESSION['role'] === 'admin') ? 'By ' . htmlspecialchars($article['username']) . ' | ' : '' ?>
                    Created: <?= $article['created_at'] ?>
                </p>
                <p><?= nl2br(htmlspecialchars($article['content'])) ?></p>

                <a class="back-button" style="background-color:#007bff;" href="edit.php?id=<?= $article['id'] ?>">✏️ Edit</a>
                <a class="back-button" style="background-color:#dc3545; margin-left:10px;" href="delete.php?id=<?= $article['id'] ?>" onclick="return confirm('Are you sure you want to delete this article?');">🗑️ Delete</a>
            </div>
        <?php endforeach; ?>
    </div>

    <footer>
        &copy; <?= date('Y') ?> WordCMS Dashboard.
    </footer>

</div>
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>

</body>
</html>
