<?php
session_start();

if (isset($_POST['btnLogin'])) {

    $role     = (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'admin' : 'customer';
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $key      = strtolower($email);
    $accounts = isset($_SESSION['accounts']) ? $_SESSION['accounts'] : [];

    if (isset($accounts[$key])) {
        // Registered account
        $acct = $accounts[$key];

        if (!password_verify($password, $acct['password'])) {
            header("Location: login.php?role=$role&error=1");
            exit;
        }

        // Tama ang password pero iba ang role (hal. customer account pero Admin ang pinili)
        if ($acct['role'] !== $role) {
            header("Location: login.php?role=$role&error=wrongrole");
            exit;
        }

        $name = $acct['first_name'];
    } else {
        // Hindi pa naka-sign up: bawal sa admin, customer lang ang pwede (pang-demo)
        if ($role === 'admin') {
            header("Location: login.php?role=$role&error=1");
            exit;
        }
        $name = ucfirst(explode('@', $email)[0]);
    }

    $_SESSION['user_id']    = 1;
    $_SESSION['first_name'] = $name;
    $_SESSION['role']       = $role;

    if ($role === 'admin') {
        header("Location: admin.php");   // admin -> admin page
    } else {
        header("Location: order.php");   // customer -> order page
    }
    exit;
}

header("Location: login.php");
exit;
?>