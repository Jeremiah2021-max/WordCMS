<?php
session_start();
require 'dbconfig.php';

$username = $_GET['user'] ?? null;
if (!$username) {
    header('Location: index.php');
    exit;
}

// Get user info
$userStmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$userStmt->execute([$username]);
$user = $userStmt->fetch();

if (!$user) {
    die("User not found.");
}

// Fetch all articles by this user with love counts and media
$stmt = $pdo->prepare("
    SELECT a.*, u.username,
        (SELECT COUNT(*) FROM loves WHERE article_id = a.id) as love_count
    FROM articles a
    JOIN users u ON a.user_id = u.id
    WHERE a.user_id = ? AND a.is_published = 1
    ORDER BY a.created_at DESC
");
$stmt->execute([$user['id']]);
$articles = $stmt->fetchAll();

// Get media for all articles
$mediaStmt = $pdo->prepare("
    SELECT * FROM media 
    WHERE article_id IN (SELECT id FROM articles WHERE user_id = ?)
    ORDER BY uploaded_at DESC
");
$mediaStmt->execute([$user['id']]);
$mediaByArticle = [];
foreach ($mediaStmt->fetchAll() as $media) {
    if (!isset($mediaByArticle[$media['article_id']])) {
        $mediaByArticle[$media['article_id']] = [];
    }
    $mediaByArticle[$media['article_id']][] = $media;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($username) ?>'s Posts - Reach</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <header>
        <h1>R e a c h</h1>
        <div class="header">
            <?php if (isset($_SESSION['user_id'])): ?>
               <p> [<?= htmlspecialchars($_SESSION['username']) ?>]</p><a class="logout-a" href="#" onclick="showLogoutConfirm()">Logout</a>
            <?php else: ?>
                <a href="auth/login.php" class="btn">Login</a> |
                <a href="auth/register.php" class="btn">Register</a>
            <?php endif; ?>
        </div>
    </header>

    <h1><?= htmlspecialchars($username) ?>'s Posts</h1>
    <p style="color: #aaa; margin-bottom: 20px;">Total posts: <?= count($articles) ?></p>

    <a class="back-button" href="index.php">← Back to Home</a>

    <div class="article-grid">
        <?php foreach ($articles as $article): ?>
            <div class="article-card">
                <?php if (isset($mediaByArticle[$article['id']])): ?>
                    <?php 
                    $firstImage = null;
                    foreach ($mediaByArticle[$article['id']] as $media) {
                        if ($media['media_type'] === 'image') {
                            $firstImage = $media;
                            break;
                        }
                    }
                    if ($firstImage):
                    ?>
                        <img src="<?= htmlspecialchars($firstImage['file_path']) ?>" alt="Article image">
                        <?php if (!empty($firstImage['description'])): ?>
                            <p class="media-description"><?= htmlspecialchars($firstImage['description']) ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
                
                <h2><a href="article.php?id=<?= $article['id'] ?>">
                    <?= htmlspecialchars($article['title']) ?>
                </a></h2>
                <p class="meta">
                    By <a href="user-posts.php?user=<?= urlencode($article['username']) ?>" class="author-link">
                        <?= htmlspecialchars($article['username']) ?>
                    </a> | ❤️ <?= $article['love_count'] ?>
                </p>
                <p><?= nl2br(htmlspecialchars(substr($article['content'], 0, 200))) ?>...</p>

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

    <?php if (empty($articles)): ?>
        <div style="text-align: center; padding: 40px; color: #aaa;">
            <p>No posts yet from <?= htmlspecialchars($username) ?></p>
        </div>
    <?php endif; ?>

    <footer>
        &copy; <?= date('Y') ?> Reach. All rights reserved.
    </footer>

    <div id="logoutModal" style="display:none;" class="modal-overlay">
        <div class="modal-box">
            <h2 class="logout-h3">Confirm Logout</h2><br>
            <p class="logout-p">Are you sure you want to log out?</p><br>
            <button onclick="window.location.href='auth/login.php'" class="confirm">Yes, Logout</button>
            <button onclick="closeLogoutConfirm()" class="cancel">Cancel</button>
        </div>
    </div>

    <script>
    function showLogoutConfirm() {
        document.getElementById('logoutModal').style.display = 'flex';
    }
    function closeLogoutConfirm() {
        document.getElementById('logoutModal').style.display = 'none';
    }

    // Auto apply dark mode from localStorage
    if (localStorage.getItem('dark') === 'true') {
        document.body.classList.add('dark-mode');
    }
    </script>

</body>
</html>
