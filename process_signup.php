<?php
if (isset($_POST['btnSignup'])) {

    $password        = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        header("Location: signup.php?error=mismatch");
        exit;
    }

    // Walang database: hindi sine-save ang account.
    header("Location: login.php?registered=1");
    exit;
}

header("Location: signup.php");
exit;
?>