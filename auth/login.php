<?php
session_start();
require '../dbconfig.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ../dashboard/dashboard.php');
    } else {
        echo "Invalid login.";
    }
}
?>
<link rel="stylesheet" href="../assets/style.css">
<div class="container">
<h2>Login</h2>
<form method="post">
    <input type="username" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
    <a class="button-sign" href="../auth/register.php">Sign up</a>

</form>

</div>
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>
