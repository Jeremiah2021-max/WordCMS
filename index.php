
<?php
session_start();
require 'dbconfig.php';

// Fetch all published articles with love counts
$stmt = $pdo->query("
    SELECT a.*, u.username,
        (SELECT COUNT(*) FROM loves WHERE article_id = a.id) as love_count
    FROM articles a
    JOIN users u ON a.user_id = u.id
    WHERE is_published = 1
    ORDER BY created_at DESC
");

$articles = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WordCMS - Home</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">

    <header class="nav">
        <div><a href="index.php"><strong>📰 WordCMS</strong></a></div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="dashboard/dashboard.php">Dashboard</a> |
                <a href="#" onclick="showLogoutConfirm()">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
            <?php else: ?>
                <a href="auth/login.php">Login</a> |
                <a href="auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <h1>Latest Update</h1>

    <?php if (isset($_SESSION['user_id'])): ?>
        <a class="back-button" href="dashboard/dashboard.php">← Go to Dashboard</a>
    <?php endif; ?>

    <div class="article-grid">
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <h2><a href="article.php?id=<?= $article['id'] ?>">
                    <?= htmlspecialchars($article['title']) ?>
                </a></h2>
                <p class="meta">
                    By <?= htmlspecialchars($article['username']) ?> | <?= $article['love_count'] ?> ❤️
                </p>
                <p><?= nl2br(htmlspecialchars($article['content'])) ?></p>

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
        <?php endforeach; ?>
    </div>

    <footer>
        &copy; <?= date('Y') ?> WordCMS. All rights reserved.
    </footer>

</div>

<div id="logoutModal" style="display:none;" class="modal-overlay">
  <div class="modal-box">
    <h3>Confirm Logout</h3>
    <p>Are you sure you want to log out?</p>
    <button onclick="window.location.href='auth/login.php'" class="modal-btn confirm">Yes, Logout</button>
    <button onclick="closeLogoutConfirm()" class="modal-btn cancel">Cancel</button>
  </div>
</div>


<script>
function showLogoutConfirm() {
    document.getElementById('logoutModal').style.display = 'flex';
}
function closeLogoutConfirm() {
    document.getElementById('logoutModal').style.display = 'none';
}
</script>

<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>

</body>
</html>
