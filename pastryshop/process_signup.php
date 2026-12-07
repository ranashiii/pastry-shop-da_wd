<?php
session_start();

// Code na alam lang ng owner. Palitan mo kung gusto mo.
define('ADMIN_CODE', 'admin1234');

if (isset($_POST['btnSignup'])) {

    $role = (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'admin' : 'customer';

    $firstName       = trim($_POST['firstName']);
    $lastName        = trim($_POST['lastName']);
    $email           = trim($_POST['email']);
    $password        = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $adminCode       = isset($_POST['adminCode']) ? $_POST['adminCode'] : '';

    if ($password !== $confirmPassword) {
        header("Location: signup.php?role=$role&error=mismatch");
        exit;
    }

    if ($role === 'admin' && $adminCode !== ADMIN_CODE) {
        header("Location: signup.php?role=$role&error=badcode");
        exit;
    }

    if (!isset($_SESSION['accounts'])) {
        $_SESSION['accounts'] = [];
    }

    $key = strtolower($email);

    if (isset($_SESSION['accounts'][$key])) {
        header("Location: signup.php?role=$role&error=emailtaken");
        exit;
    }

    // Walang database: sa session muna naka-save ang account (pang-demo).
    $_SESSION['accounts'][$key] = [
        'first_name' => $firstName,
        'last_name'  => $lastName,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'role'       => $role,
    ];

    // Auto-login pagkatapos mag-sign up
    $_SESSION['user_id']    = 1;
    $_SESSION['first_name'] = $firstName;
    $_SESSION['role']       = $role;

    if ($role === 'admin') {
        header("Location: admin.php");   // admin -> admin page
    } else {
        header("Location: order.php");   // customer -> order page
    }
    exit;
}

header("Location: signup.php");
exit;
?>