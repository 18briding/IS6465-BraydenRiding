<nav class="site-nav">
    <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="card-list.php" class="nav-btn">Gift Card List</a>
        <?php if (isAdmin()): ?>
            <a href="card-add.php" class="nav-btn">Add Gift Card</a>
            <a href="cust-add.php" class="nav-btn">Add Customer</a>
        <?php endif; ?>
        <?php if (isCustomer()): ?>
            <a href="customer-profile.php" class="nav-btn">My Account</a>
        <?php endif; ?>
        <a href="redeem.php" class="nav-btn">Redeem Gift Card</a>
        <a href="logout.php" class="nav-btn">Log Out</a>
    <?php else: ?>
        <a href="login.php" class="nav-btn">Log In</a>
    <?php endif; ?>
</nav>
    </header>
    <main class="main-container">
