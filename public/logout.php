<?php
session_start();      // mulai session
session_destroy();    // hapus semua session
header("Location: login.php"); // kembali ke login
exit;
?>