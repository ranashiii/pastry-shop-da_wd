<?php
session_start();

require __DIR__ . '/db.php';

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

    // database na ang chine-check kung existing ang account.
    $key = strtolower($email);

    $check = $pdo->prepare("SELECT userid FROM tblaccount WHERE LOWER(accountname) = LOWER(?)");
    $check->execute([$key]);

    if ($check->fetch()) {
        header("Location: signup.php?role=$role&error=emailtaken");
        exit;
    }

    // Dito na talaga nase-save ang account sa Supabase tblaccount.
    $databaseRole = ($role === 'admin') ? 'admin' : 'user';

    $stmt = $pdo->prepare("
        INSERT INTO tblaccount (accountname, userpassword, usercategory, first_name, last_name)
        VALUES (?, ?, ?, ?, ?)
        RETURNING userid
    ");

    try {
        $stmt->execute([$email, password_hash($password, PASSWORD_DEFAULT), $databaseRole, $firstName, $lastName]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23505') {   // email na ginamit na
            header("Location: signup.php?role=$role&error=emailtaken");
            exit;
        }
        throw $e;
    }

    $newUserId = $stmt->fetchColumn();

    $_SESSION['user_id']    = $newUserId;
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