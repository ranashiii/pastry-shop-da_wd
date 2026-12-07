<?php
session_start();

// Tanggalin lang ang login info. Iniiwan ang mga naka-sign up na account.
unset($_SESSION['user_id'], $_SESSION['first_name'], $_SESSION['role']);

header("Location: index.php");
exit;
?>