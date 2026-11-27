<?php
require_once 'includes/db.php'; require_once 'includes/auth.php'; require_once 'includes/authorization.php';
requireRole('Customer'); $pdo=openDatabase();
$stmt=$pdo->prepare('SELECT u.userName,u.firstName,u.lastName,a.accountType,a.points FROM USER u JOIN ACCOUNT a ON a.userId=u.userId WHERE u.userId=?'); $stmt->execute([(int)$_SESSION['user_id']]); $profile=$stmt->fetch();
require_once 'includes/header.php'; require_once 'includes/nav.php'; ?>
<section><h2 class="page-title">My Account</h2><?php if(!$profile):?><div class="error-msg">Your account information could not be found.</div><?php else:?><div class="account-details"><p><strong>Name:</strong> <?php echo htmlspecialchars($profile['firstName'].' '.$profile['lastName']);?></p><p><strong>Username:</strong> <?php echo htmlspecialchars($profile['userName']);?></p><p><strong>Account Type:</strong> <?php echo htmlspecialchars($profile['accountType']);?></p><p><strong>Available Reward Points:</strong> <?php echo htmlspecialchars(number_format($profile['points']));?></p></div><?php endif;?></section><?php require_once 'includes/footer.php'; ?>
