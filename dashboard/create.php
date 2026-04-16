<?php
session_start();
require '../dbconfig.php';
require '../includes/upload-handler.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$uploadHandler = new MediaUploadHandler();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Insert article
    $stmt = $pdo->prepare("INSERT INTO articles (user_id, title, content, author) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['title'],
        $_POST['content'],
        $_SESSION['username']
    ]);
    $articleId = $pdo->lastInsertId();
    
    // Handle image uploads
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
                        $articleId,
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
    
    // Handle video uploads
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
                        $articleId,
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
    <title>Create Article - Reach</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<a class="back-button" href="dashboard.php">← Back to Dashboard</a>

<h2>Create Article</h2>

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
        <input type="text" id="title" name="title" placeholder="Article Title" required>
    </div>
    
    <div style="margin-bottom: 20px;">
        <label for="content">Content:</label>
        <textarea id="content" name="content" placeholder="Write your article content here..." required></textarea>
    </div>
    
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
    
    <button type="submit">Publish Article</button>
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
