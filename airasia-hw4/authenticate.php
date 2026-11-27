<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

startAppSession();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$pdo = openDatabase();
$stmt = $pdo->prepare('SELECT userId, userName, password, role FROM USER WHERE userName = ?');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$user['userId'];
$_SESSION['username'] = $user['userName'];
$_SESSION['role'] = $user['role'];
header('Location: card-list.php');
exit;
?>
