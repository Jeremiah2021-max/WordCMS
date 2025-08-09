<?php
session_start();
require '../dbconfig.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle password change
    if (!empty($_POST['new_password'])) {
        $newPass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$newPass, $userId]);
        $success = "Password updated successfully.";
    }
    // Handle display name change (admin only, or optional if you add a name field)
    // Future logic for delete account could go here
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings - NewsCMS</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <header class="nav">
        <div><a href="../index.php"><strong>📰 WordCMS</strong></a></div>
        <div>
            <a href="dashboard.php">Dashboard</a> |
             |                <a href="#" onclick="showLogoutConfirm()">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </div>
    </header>

    <h1>Settings</h1>

    <?php if ($success): ?>
        <p style="color: green;"><?= $success ?></p>
    <?php elseif ($error): ?>
        <p style="color: red;"><?= $error ?></p>
    <?php endif; ?>
    <h3>Dark Mode
    <label class="switch">
        <input type="checkbox" id="darkToggle">
        <span class="slider"></span> 
    </label></h3>

    <form method="post">
        <h3>Change Password</h3>
        <label for="new_password">New Password</label>
        <input type="password" name="new_password" required>
        <button type="submit">Update Password</button>
    </form>
    
    <div id="logoutModal" style="display:none;" class="modal-overlay">
        <div class="modal-box">
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to log out?</p>
            <button onclick="window.location.href='login.php'" class="modal-btn confirm">Yes, Logout</button>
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

    

    <!-- Future options:
    <form method="post">
        <h3>🗑️ Delete Account</h3>
        <button name="delete_account" onclick="return confirm('Delete your account?')">Delete My Account</button>
    </form>
    -->

    <footer>
        &copy; <?= date('Y') ?> WordCMS
    </footer>
</div>




<script>
  const toggle = document.getElementById('darkToggle');
  const isDark = localStorage.getItem('dark') === 'true';

  document.body.classList.toggle('dark-mode', isDark);
  toggle.checked = isDark;

  toggle.addEventListener('change', () => {
    document.body.classList.toggle('dark-mode', toggle.checked);
    localStorage.setItem('dark', toggle.checked);
  });
</script>

</body>

</html>
