<?php
require_once 'includes/db.php'; require_once 'includes/auth.php'; require_once 'includes/authorization.php';
requireRole('Admin');
$data = ['username'=>'', 'firstName'=>'', 'lastName'=>'', 'accountType'=>'Standard', 'points'=>'0']; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $field => $value) $data[$field] = trim($_POST[$field] ?? '');
    $password = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_.-]{3,100}$/', $data['username'])) $errors['username'] = 'Username must be 3-100 letters, numbers, dots, dashes, or underscores.';
    if (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
    if ($data['firstName'] === '') $errors['firstName'] = 'First name is required.';
    if ($data['lastName'] === '') $errors['lastName'] = 'Last name is required.';
    if (!in_array($data['accountType'], ['Standard','Gold','Platinum'], true)) $errors['accountType'] = 'Select a valid account type.';
    if (filter_var($data['points'], FILTER_VALIDATE_INT) === false || (int)$data['points'] < 0) $errors['points'] = 'Starting points must be a non-negative whole number.';
    $pdo = openDatabase();
    if (!isset($errors['username'])) { $check=$pdo->prepare('SELECT 1 FROM USER WHERE userName=?'); $check->execute([$data['username']]); if ($check->fetch()) $errors['username']='That username is already in use.'; }
    if (!$errors) try { $pdo->beginTransaction(); $stmt=$pdo->prepare('INSERT INTO USER (userName,password,firstName,lastName,role) VALUES (?,?,?,?,?)'); $stmt->execute([$data['username'], password_hash($password, PASSWORD_DEFAULT), $data['firstName'], $data['lastName'], 'Customer']); $stmt=$pdo->prepare('INSERT INTO ACCOUNT (userId,accountType,points) VALUES (?,?,?)'); $stmt->execute([(int)$pdo->lastInsertId(),$data['accountType'],(int)$data['points']]); $pdo->commit(); header('Location: cust-add.php?created=1'); exit; } catch (Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); $errors['database']='The customer could not be created. Please try again.'; }
}
require_once 'includes/header.php'; require_once 'includes/nav.php'; ?>
<section><h2 class="page-title">Add a New Customer</h2><?php if(isset($_GET['created'])):?><div class="success-msg">Customer created successfully.</div><?php endif;?><?php if(isset($errors['database'])):?><div class="error-msg"><?php echo htmlspecialchars($errors['database']);?></div><?php endif;?>
<form action="cust-add.php" method="post" class="form-card">
<div class="form-group"><label for="username">Username:</label><input type="text" id="username" name="username" value="<?php echo htmlspecialchars($data['username']);?>" required><?php if(isset($errors['username'])):?><span class="field-error"><?php echo htmlspecialchars($errors['username']);?></span><?php endif;?></div>
<div class="form-group"><label for="password">Password:</label><input type="password" id="password" name="password" required><?php if(isset($errors['password'])):?><span class="field-error"><?php echo htmlspecialchars($errors['password']);?></span><?php endif;?></div>
<div class="form-group"><label for="firstName">First Name:</label><input type="text" id="firstName" name="firstName" value="<?php echo htmlspecialchars($data['firstName']);?>" required></div><div class="form-group"><label for="lastName">Last Name:</label><input type="text" id="lastName" name="lastName" value="<?php echo htmlspecialchars($data['lastName']);?>" required></div>
<div class="form-group"><label for="accountType">Account Type:</label><select id="accountType" name="accountType"><option value="Standard">Standard</option><option value="Gold">Gold</option><option value="Platinum">Platinum</option></select></div><div class="form-group"><label for="points">Starting Points:</label><input type="number" id="points" name="points" value="<?php echo htmlspecialchars($data['points']);?>" min="0" required><?php if(isset($errors['points'])):?><span class="field-error"><?php echo htmlspecialchars($errors['points']);?></span><?php endif;?></div>
<div class="form-actions"><button type="submit" class="btn">Create Customer</button></div></form></section><?php require_once 'includes/footer.php'; ?>
