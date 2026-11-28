<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/authorization.php';
require_once 'includes/validation.php';

requireRole(['Customer', 'Admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: card-list.php');
    exit;
}

$cardId = validateId($_POST['card_id'] ?? 0);
if (!$cardId) {
    header('Location: card-list.php');
    exit;
}

$source = ($_POST['source'] ?? '') === 'details' ? 'details' : 'list';

$cancelUrl = 'card-list.php';
if ($source === 'details') {
    $cancelUrl = 'card-details.php?card_id=' . $cardId;
}

$pdo = openDatabase();
$cardStmt = $pdo->prepare('SELECT cardId, cardName, cardValue, points FROM GIFTCARD WHERE cardId = ?');
$cardStmt->execute([$cardId]);
$card = $cardStmt->fetch();
$accountStmt = $pdo->prepare('SELECT points FROM ACCOUNT WHERE userId = ?');
$accountStmt->execute([(int)$_SESSION['user_id']]);
$account = $accountStmt->fetch();

if (!$card || !$account) {
    header('Location: card-list.php');
    exit;
}

$hasEnoughPoints = (int)$account['points'] >= (int)$card['points'];
$remainingPoints = (int)$account['points'] - (int)$card['points'];
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
<section>
    <h2 class="page-title">Confirm Gift Card Redemption</h2>
    <div class="redemption-summary">
        <p><strong>Gift Card:</strong> <?php echo htmlspecialchars($card['cardName']); ?></p>
        <p><strong>Dollar Amount:</strong> $<?php echo htmlspecialchars(number_format($card['cardValue'], 2)); ?></p>
        <p><strong>Points to Redeem:</strong> <?php echo htmlspecialchars(number_format($card['points'])); ?></p>
        <p><strong>Current Point Balance:</strong> <?php echo htmlspecialchars(number_format($account['points'])); ?></p>
        <?php if ($hasEnoughPoints): ?>
            <p><strong>Remaining Point Balance:</strong> <?php echo htmlspecialchars(number_format($remainingPoints)); ?></p>
        <?php else: ?>
            <p class="field-error">You do not have enough points to redeem this gift card.</p>
        <?php endif; ?>
    </div>
    <div class="action-buttons">
        <?php if ($hasEnoughPoints): ?>
            <form action="process-redemption.php" method="post" class="inline-form">
                <input type="hidden" name="card_id" value="<?php echo (int)$card['cardId']; ?>">
                <input type="hidden" name="confirm_redemption" value="yes">
                <button type="submit" class="btn">Redeem Gift Card</button>
            </form>
        <?php endif; ?>
        <a href="<?php echo htmlspecialchars($cancelUrl); ?>" class="btn btn-secondary">Cancel</a>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
