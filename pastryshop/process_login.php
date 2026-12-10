
<?php
session_start();

require __DIR__ . '/db.php';

if (!isset($_POST['btnLogin'])) {
    header("Location: login.php");
    exit;
}

$role = (isset($_POST['role']) && $_POST['role'] === 'admin')
    ? 'admin'
    : 'customer';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare(
    "SELECT * FROM tblaccount WHERE LOWER(accountname) = LOWER(?)"
);
$stmt->execute([$email]);

$acct = $stmt->fetch();

if (!$acct || !password_verify($password, $acct['userpassword'])) {
    header("Location: login.php?role=" . urlencode($role) . "&error=1");
    exit;
}

$databaseRole = ($role === 'admin') ? 'admin' : 'user';

if ($acct['usercategory'] !== $databaseRole) {
    header("Location: login.php?role=" . urlencode($role) . "&error=wrongrole");
    exit;
}

$name = !empty($acct['first_name'])
    ? trim($acct['first_name'])
    : ucfirst(explode('@', $email)[0]);

$_SESSION['user_id'] = $acct['userid'];
$_SESSION['first_name'] = $name;
$_SESSION['role'] = $role;

if ($role === 'admin') {
    header("Location: admin.php");
} else {
    header("Location: index.php");
}
exit;
