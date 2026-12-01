
<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Home';

require_once __DIR__ . '/../includes/header.php';

?>

<div class="container">

    <?php if (isLoggedIn()): ?>

        <div class="welcome-section">

            <h1>
                Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!
            </h1>

            <p>You are successfully logged in to RupeeTrack.</p>

            <p>
                Your email:
                <?= htmlspecialchars($_SESSION['user_email']) ?>
            </p>

            <a
                href="<?= BASE_URL ?>/dashboard.php"
                class="btn-primary"
            >
                View Dashboard
            </a>

            <a
                href="<?= BASE_URL ?>/expenses/index.php"
                class="btn-primary"
            >
                Manage Expenses
            </a>

            <a
                href="<?= BASE_URL ?>/categories/index.php"
                class="btn-secondary"
            >
                Manage Categories
            </a>

            <a
                href="<?= BASE_URL ?>/budgets/index.php"
                class="btn-secondary"
            >
                Manage Budgets
            </a>

            <a href="<?= BASE_URL ?>/reports/index.php" class="btn-secondary">
    Reports & Analytics
</a>

            <form action="<?= BASE_URL ?>/auth/logout.php" method="POST" style="display: inline;">

    <input
        type="hidden"
        name="auth_csrf_token"
        value="<?= e(authCsrfToken()) ?>"
    >

    <button type="submit" class="btn btn-danger">
        Logout
    </button>

</form>

        </div>

    <?php else: ?>

        <div class="welcome-section">

            <h1>Welcome to RupeeTrack</h1>

            <p>
                Manage your personal expenses and understand your spending.
            </p>

            <a
                href="<?= BASE_URL ?>/auth/login.php"
                class="btn-primary"
            >
                Login
            </a>

            <a
                href="<?= BASE_URL ?>/auth/register.php"
                class="btn-secondary"
            >
                Register
            </a>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
