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
?>

<div class="article-card">
<h1><?= htmlspecialchars($article['title']) ?></h1>
<p><strong>By:</strong> <?= htmlspecialchars($article['username']) ?></p>
<p><em>Published on:</em> <?= $article['created_at'] ?></p>
<p><?= nl2br(htmlspecialchars($article['content'])) ?></p>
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
        <p>❤️ You loved this</p>
    <?php endif; ?>
<?php endif; ?>
</div>
<a class="back-button" href="dashboard.php">← Back to Dashboard</a>

<link rel="stylesheet" href="../assets/style.css">

<p><a href="index.php">← Back to Articles</a></p>
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>
