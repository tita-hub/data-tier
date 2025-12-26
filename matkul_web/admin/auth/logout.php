<?php
session_start();
// Hapus semua data dalam session
session_unset();
// Hancurkan session agar user logout
session_destroy();
header("Location: ./auth/login.php");
?>
