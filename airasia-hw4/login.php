<?php
require_once 'includes/auth.php';
require_once 'includes/authorization.php';
startAppSession();
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
require_once 'includes/header.php';
require_once 'includes/nav.php';
?>
    <div class="container">
        <header>
            <h1>Log in to see rewards</h1>
        </header>

        <main>
            <?php if (isset($_GET['logged_out'])): ?><div class="success-msg">You have been logged out.</div><?php endif; ?>
            <?php if ($error): ?><div class="error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <form action="authenticate.php" method="post" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
        </main>
    </div>

    <?php require_once 'includes/footer.php'; ?>
