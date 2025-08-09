<?php
session_start();
session_destroy();
header('Location: ../login.php');
?>
<link rel="stylesheet" href="../assets/style.css">
<script>
  // Auto apply dark mode from localStorage
  if (localStorage.getItem('dark') === 'true') {
    document.body.classList.add('dark-mode');
  }
</script>
