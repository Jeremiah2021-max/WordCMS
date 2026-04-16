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
    <title>Dashboard - Reach</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

    <header class="nav">
        <h1><strong> W o r d CMS</strong></h1>
        <p><strong>Welcome, <?= htmlspecialchars($_SESSION['username']) ?></strong></p>
        <a href="settings.php" style="margin-left: 15px;"><strong>|||</strong></a>
    </header>

    <h1>Your Dashboard</h1>

    <a class="back-button" href="../index.php">Back to Articles</a>
    <a class="create-button" href="create.php">+ Create Article</a>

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

                <a class="option-button"  href="edit.php?id=<?= $article['id'] ?>">Edit</a>
                <a class="option-button"  href="delete.php?id=<?= $article['id'] ?>" onclick="return confirm('Are you sure you want to delete this article?');">Delete</a>
            </div><br><br>
        <?php endforeach; ?>
    </div>

    <footer>
        &copy; <?= date('Y') ?> WordCMS By Jeremiah Klottey Mensah.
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
