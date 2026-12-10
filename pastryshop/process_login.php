<?php
session_start();

require __DIR__ . '/db.php';

if (isset($_POST['btnLogin'])) {

    $role     = (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'admin' : 'customer';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $key = strtolower($email);

    // Kunin ang account mula sa database.
    $stmt = $pdo->prepare("SELECT * FROM tblaccount WHERE LOWER(accountname) = LOWER(?)");
    $stmt->execute([$key]);

    $acct = $stmt->fetch();

    if ($acct) {
        // Registered account

        if (!password_verify($password, $acct['userpassword'])) {
            header("Location: login.php?role=$role&error=1");
            exit;
        }

        // Tama ang password pero iba ang role.
        $databaseRole = ($role === 'admin') ? 'admin' : 'user';

        if ($acct['usercategory'] !== $databaseRole) {
            header("Location: login.php?role=$role&error=wrongrole");
            exit;
        }

        // Gamitin ang first_name kung meron sa database
        $name = !empty($acct['first_name'])
            ? trim($acct['first_name'])
            : ucfirst(explode('@', $email)[0]);

    } else {
        // Hindi pa naka-sign up.
        header("Location: login.php?role=$role&error=1");
        exit;
    }

    $_SESSION['user_id']    = $acct['userid'];
    $_SESSION['first_name'] = $name;
    $_SESSION['role']       = $role;

    if ($role === 'admin') {
        header("Location: admin.php");   // admin -> admin page
    } else {
        header("Location: index.php");   // customer -> Home page
    }
    exit;
}

header("Location: login.php");
exit;
?>