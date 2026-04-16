<?php
session_start();
require '../dbconfig.php';
require '../includes/upload-handler.php';

$id = $_GET['id'] ?? null;
if (!$id) die("Missing article ID.");

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article || ($_SESSION['user_id'] != $article['user_id'] && $_SESSION['role'] !== 'admin')) {
    die("Access denied.");
}

// Fetch existing media
$mediaStmt = $pdo->prepare("SELECT * FROM media WHERE article_id = ?");
$mediaStmt->execute([$id]);
$mediaItems = $mediaStmt->fetchAll();

$uploadHandler = new MediaUploadHandler();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update article
    $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ? WHERE id = ?");
    $stmt->execute([$_POST['title'], $_POST['content'], $id]);
    
    // Handle media deletions
    if (isset($_POST['delete_media'])) {
        foreach ($_POST['delete_media'] as $mediaId) {
            $mediaStmt = $pdo->prepare("SELECT file_path FROM media WHERE id = ?");
            $mediaStmt->execute([$mediaId]);
            $mediaItem = $mediaStmt->fetch();
            if ($mediaItem) {
                $uploadHandler->deleteFile($mediaItem['file_path']);
                $delStmt = $pdo->prepare("DELETE FROM media WHERE id = ?");
                $delStmt->execute([$mediaId]);
            }
        }
    }
    
    // Handle new image uploads
    if (isset($_FILES['images']) && is_array($_FILES['images']['tmp_name'])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            if (!empty($tmpName)) {
                $file = [
                    'tmp_name' => $_FILES['images']['tmp_name'][$key],
                    'name' => $_FILES['images']['name'][$key],
                    'size' => $_FILES['images']['size'][$key]
                ];
                $result = $uploadHandler->uploadImage($file);
                if ($result['success']) {
                    $stmt = $pdo->prepare("INSERT INTO media (article_id, media_type, file_path, file_name, description) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $id,
                        'image',
                        $result['path'],
                        $_FILES['images']['name'][$key],
                        $_POST['image_descriptions'][$key] ?? ''
                    ]);
                } else {
                    $errors[] = "Image upload failed: " . $result['error'];
                }
            }
        }
    }
    
    // Handle new video uploads
    if (isset($_FILES['videos']) && is_array($_FILES['videos']['tmp_name'])) {
        foreach ($_FILES['videos']['tmp_name'] as $key => $tmpName) {
            if (!empty($tmpName)) {
                $file = [
                    'tmp_name' => $_FILES['videos']['tmp_name'][$key],
                    'name' => $_FILES['videos']['name'][$key],
                    'size' => $_FILES['videos']['size'][$key]
                ];
                $result = $uploadHandler->uploadVideo($file);
                if ($result['success']) {
                    $stmt = $pdo->prepare("INSERT INTO media (article_id, media_type, file_path, file_name, description) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $id,
                        'video',
                        $result['path'],
                        $_FILES['videos']['name'][$key],
                        $_POST['video_descriptions'][$key] ?? ''
                    ]);
                } else {
                    $errors[] = "Video upload failed: " . $result['error'];
                }
            }
        }
    }
    
    // Update media descriptions
    if (isset($_POST['media_descriptions'])) {
        foreach ($_POST['media_descriptions'] as $mediaId => $description) {
            $stmt = $pdo->prepare("UPDATE media SET description = ? WHERE id = ?");
            $stmt->execute([$description, $mediaId]);
        }
    }
    
    if (empty($errors)) {
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article - Reach</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<a class="back-button" href="dashboard.php">← Back to Dashboard</a>

<h2>Edit Article</h2>

<?php if (!empty($errors)): ?>
    <div style="background-color: #E63946; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <strong>Errors:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div style="margin-bottom: 20px;">
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($article['title']) ?>" required>
    </div>
    
    <div style="margin-bottom: 20px;">
        <label for="content">Content:</label>
        <textarea id="content" name="content" required><?= htmlspecialchars($article['content']) ?></textarea>
    </div>
    
    <?php if (!empty($mediaItems)): ?>
    <div style="margin-bottom: 20px; padding: 15px; background-color: rgba(255, 107, 53, 0.1); border-radius: 8px; border-left: 3px solid #FF6B35;">
        <h3 style="margin-top: 0;">Current Media</h3>
        <?php foreach ($mediaItems as $media): ?>
            <div style="padding: 15px; margin-bottom: 15px; background-color: rgba(0, 0, 0, 0.2); border-radius: 8px;">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <?php if ($media['media_type'] === 'image'): ?>
                            <img src="../<?= htmlspecialchars($media['file_path']) ?>" style="max-width: 200px; border-radius: 8px; margin-bottom: 10px;">
                        <?php else: ?>
                            <video style="max-width: 200px; border-radius: 8px; margin-bottom: 10px;" controls>
                                <source src="../<?= htmlspecialchars($media['file_path']) ?>">
                            </video>
                        <?php endif; ?>
                        <input type="text" name="media_descriptions[<?= $media['id'] ?>]" value="<?= htmlspecialchars($media['description']) ?>" placeholder="Description" style="width: 100%; margin-bottom: 10px;">
                    </div>
                    <label style="margin-left: 15px;">
                        <input type="checkbox" name="delete_media[]" value="<?= $media['id'] ?>">
                        Delete
                    </label>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <div style="margin-bottom: 20px; padding: 15px; background-color: rgba(255, 107, 53, 0.1); border-radius: 8px; border-left: 3px solid #FF6B35;">
        <h3 style="margin-top: 0;">Add Images</h3>
        <input type="file" name="images[]" multiple accept="image/*">
        <p style="font-size: 0.9em; color: #aaa; margin-top: 8px;">Max 5MB per image. Formats: JPG, PNG, GIF, WebP</p>
        
        <div id="imageDescriptions"></div>
        <button type="button" onclick="addImageDescription()" style="margin-top: 10px; background-color: #2d3748;">+ Add Description Field</button>
    </div>
    
    <div style="margin-bottom: 20px; padding: 15px; background-color: rgba(230, 57, 70, 0.1); border-radius: 8px; border-left: 3px solid #E63946;">
        <h3 style="margin-top: 0;">Add Videos</h3>
        <input type="file" name="videos[]" multiple accept="video/*">
        <p style="font-size: 0.9em; color: #aaa; margin-top: 8px;">Max 50MB per video. Formats: MP4, MPEG, MOV, WebM</p>
        
        <div id="videoDescriptions"></div>
        <button type="button" onclick="addVideoDescription()" style="margin-top: 10px; background-color: #2d3748;">+ Add Description Field</button>
    </div>
    
    <button type="submit">Update Article</button>
</form>

<script>
function addImageDescription() {
    const container = document.getElementById('imageDescriptions');
    const index = container.children.length;
    const div = document.createElement('div');
    div.style.marginTop = '10px';
    div.innerHTML = `<input type="text" name="image_descriptions[]" placeholder="Image description (optional)" style="margin-top: 10px;">`;
    container.appendChild(div);
}

function addVideoDescription() {
    const container = document.getElementById('videoDescriptions');
    const index = container.children.length;
    const div = document.createElement('div');
    div.style.marginTop = '10px';
    div.innerHTML = `<input type="text" name="video_descriptions[]" placeholder="Video description (optional)" style="margin-top: 10px;">`;
    container.appendChild(div);
}

// Auto apply dark mode from localStorage
if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
}
</script>
</body>
</html>
