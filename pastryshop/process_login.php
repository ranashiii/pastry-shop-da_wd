<?php
session_start();

if (isset($_POST['btnLogin'])) {

    $email    = trim($_POST['email']);
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'order.php';

    // Only allow redirecting to known local pages — never to an external URL.
    $allowedRedirects = ['index.php', 'order.php', 'products.php', 'about.php', 'contact.php'];
    if (!in_array($redirect, $allowedRedirects)) {
        $redirect = 'index.php';
    }

    // Walang database: tinatanggap ang kahit anong email at password.
    // Ang pangalan ay kinukuha sa unang bahagi ng email.
    $name = ucfirst(explode('@', $email)[0]);

    $_SESSION['user_id']    = 1;
    $_SESSION['first_name'] = $name;

    header("Location: $redirect");
    exit;
}

header("Location: login.php");
exit;
?>