<?php
session_start();
require 'dbconfig.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die("No article ID provided.");
}

// Fetch article with author and love count
$stmt = $pdo->prepare("
    SELECT a.*, u.username,
           (SELECT COUNT(*) FROM loves WHERE article_id = a.id) as love_count
    FROM articles a
    JOIN users u ON a.user_id = u.id
    WHERE a.id = ? AND a.is_published = 1
");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    die("Article not found.");
}

// Fetch media for this article
$mediaStmt = $pdo->prepare("SELECT * FROM media WHERE article_id = ? ORDER BY uploaded_at ASC");
$mediaStmt->execute([$id]);
$mediaItems = $mediaStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - Reach</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<a class="back-button" href="index.php">← Back to Articles</a>

<div class="article-card" style="max-width: 900px; margin: 0 auto;">
    <h1><?= htmlspecialchars($article['title']) ?></h1>
    <p class="meta">
        <strong>By:</strong> <a href="user-posts.php?user=<?= urlencode($article['username']) ?>" class="author-link">
            <?= htmlspecialchars($article['username']) ?>
        </a>
    </p>
    <p><em>Published on:</em> <?= $article['created_at'] ?></p>
    
    <p><?= nl2br(htmlspecialchars($article['content'])) ?></p>
    
    <?php if (!empty($mediaItems)): ?>
        <div class="media-gallery">
            <h3>Media</h3>
            <?php foreach ($mediaItems as $media): ?>
                <div class="media-item">
                    <?php if ($media['media_type'] === 'image'): ?>
                        <img src="<?= htmlspecialchars($media['file_path']) ?>" alt="<?= htmlspecialchars($media['file_name']) ?>">
                    <?php else: ?>
                        <video controls style="max-width: 100%;">
                            <source src="<?= htmlspecialchars($media['file_path']) ?>">
                            Your browser does not support video playback.
                        </video>
                    <?php endif; ?>
                    <?php if (!empty($media['description'])): ?>
                        <p class="media-description"><?= htmlspecialchars($media['description']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <p><strong>Loves:</strong> <?= $article['love_count'] ?> ❤️</p>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $article['user_id']): ?>
        <?php
            $check = $pdo->prepare("SELECT id FROM loves WHERE user_id = ? AND article_id = ?");
            $check->execute([$_SESSION['user_id'], $article['id']]);
            $alreadyLoved = $check->fetch();
        ?>
        <?php if (!$alreadyLoved): ?>
            <form method="post" action="love.php">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">
                <button type="submit">❤️ Love</button>
            </form>
        <?php else: ?>
            <p><em>❤️ You loved this</em></p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>

</body>
</html>
