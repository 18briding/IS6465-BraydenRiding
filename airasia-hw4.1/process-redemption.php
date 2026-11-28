<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/authorization.php';
require_once 'includes/validation.php';

requireRole(['Customer', 'Admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['confirm_redemption'] ?? '') !== 'yes') {
    header('Location: card-list.php');
    exit;
}

$cardId = validateId($_POST['card_id'] ?? 0);
if (!$cardId) {
    header('Location: card-list.php');
    exit;
}

$pdo = openDatabase();
$message = '';
$success = false;
$newPoints = null;
$card = null;

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT accountId, points FROM ACCOUNT WHERE userId = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $account = $stmt->fetch();
    $stmt = $pdo->prepare('SELECT cardId, cardName, cardValue, points FROM GIFTCARD WHERE cardId = ?');
    $stmt->execute([$cardId]);
    $card = $stmt->fetch();
    if (!$account || !$card) throw new RuntimeException('The selected gift card or customer account was not found.');
    if ((int)$account['points'] < (int)$card['points']) throw new DomainException('You do not have enough points to redeem this gift card.');
    $stmt = $pdo->prepare('INSERT INTO REDEMPTION (date, accountId, cardId, pointsRedeemed) VALUES (?, ?, ?, ?)');
    $stmt->execute([date('Y-m-d H:i:s'), $account['accountId'], $card['cardId'], $card['points']]);
    $stmt = $pdo->prepare('UPDATE ACCOUNT SET points = points - ? WHERE accountId = ? AND points >= ?');
    $stmt->execute([$card['points'], $account['accountId'], $card['points']]);
    if ($stmt->rowCount() !== 1) throw new RuntimeException('Your point balance changed before redemption could be completed.');
    $pdo->commit();
    $success = true;
    $newPoints = (int)$account['points'] - (int)$card['points'];
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $message = $e->getMessage();
}

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<section>
    <h2 class="page-title">Gift Card Redemption</h2>
    <?php if ($success): ?>
        <div class="success-msg">
            <p>You redeemed <strong><?php echo htmlspecialchars($card['cardName']); ?></strong> (value: $<?php echo htmlspecialchars(number_format($card['cardValue'], 2)); ?>).</p>
            <p>Your updated point balance is <strong><?php echo htmlspecialchars(number_format($newPoints)); ?></strong>.</p>
        </div>
    <?php else: ?>
        <div class="error-msg"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    <a class="btn" href="card-list.php">Back to Gift Card List</a>
</section>
<?php require_once 'includes/footer.php'; ?>
