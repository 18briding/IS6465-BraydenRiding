<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/authorization.php';
require_once 'includes/validation.php';
require_once 'services/giftcardService.php';
requireLogin();

$pdo = openDatabase();
$cardId = isset($_GET['card_id']) ? validateId($_GET['card_id']) : 0;
$card = $cardId > 0 ? getGiftCardById($pdo, $cardId) : null;

require_once 'includes/header.php';
require_once 'includes/nav.php';
?>

<div class="container">
    <div class="top-action-bar">
        <a href="card-list.php" class="btn">&larr; Back to Gift Card List</a>
    </div>

    <section>
        <?php if (!$card): ?>
            <h2>Gift Card Not Found</h2>
            <p>The requested gift card does not exist or an invalid ID was provided.</p>
        <?php else: ?>
            <h2>Gift Card Details</h2>

            <div class="card-details-box">
                <?php $imgName = getCardImageFileName($card['cardName']); ?>
                <img src="images/<?php echo htmlspecialchars($imgName); ?>" alt="<?php echo htmlspecialchars($card['cardName']); ?> Gift Card" class="detail-img">

                <div class="card-info">
                    <h3><?php echo htmlspecialchars($card['cardName']); ?></h3>
                    <p><strong>Card Type:</strong> <?php echo htmlspecialchars($card['cardType']); ?></p>
                    <p><strong>Card Value:</strong> $<?php echo htmlspecialchars(number_format($card['cardValue'], 2)); ?></p>
                    <p><strong>Points Required:</strong> <?php echo htmlspecialchars(number_format($card['points'])); ?> points</p>
                </div>
            </div>

                <!-- Admin-only Gift Card management actions -->
                <?php if (isAdmin()): ?>
                    <div class="action-buttons">
                        <a href="card-update.php?card_id=<?php echo $card['cardId']; ?>" class="btn btn-update"> Update Gift Card</a>

                        <a href="card-delete.php?card_id=<?php echo $card['cardId']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete this gift card?');"> Delete Gift Card</a>
                    </div>
                <?php endif; ?>

                <!-- Available to the permitted redemption role -->
                <form action="redeem.php" method="post" class="form-actions">
                    <input type="hidden" name="card_id" value="<?php echo (int)$card['cardId']; ?>">
                    <input type="hidden" name="source" value="details">

                    <button type="submit" class="btn">
                        Redeem
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php
// Include shared footer template
require_once 'includes/footer.php';
?>
