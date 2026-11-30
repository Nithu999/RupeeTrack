<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

redirectIfLoggedIn();

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? null;

    // CSRF validation
    if (!verifyAuthCsrfToken($csrfToken)) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    }

    // Input validation
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {

        try {
            $sql = "
                SELECT user_id, full_name, email, password_hash
                FROM users
                WHERE LOWER(email) = LOWER(:email)
                LIMIT 1
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':email' => $email
            ]);

            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {

                // Prevent session fixation
                session_regenerate_id(true);

                // Store authenticated user details
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];

                // Remove the login CSRF token
                unset($_SESSION['auth_csrf_token']);

                header('Location: ' . BASE_URL . '/');
                exit;

            } else {
                $errors[] = 'Incorrect email or password.';
            }

        } catch (PDOException $e) {

            error_log('Login error: ' . $e->getMessage());

            $errors[] = 'Something went wrong. Please try again later.';
        }
    }
}

$pageTitle = 'Login';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="auth-container">

    <div class="auth-card">

        <h1>Welcome Back</h1>

        <p class="auth-subtitle">
            Login to your RupeeTrack account.
        </p>

        <?php if (!empty($_SESSION['success_message'])): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
            </div>

            <?php unset($_SESSION['success_message']); ?>

        <?php endif; ?>

        <?php if (!empty($errors)): ?>

            <div class="alert alert-error">

                <?php foreach ($errors as $error): ?>

                    <p><?= htmlspecialchars($error) ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(authCsrfToken()) ?>"
            >

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email) ?>"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit" class="btn-primary">
                Login
            </button>

        </form>

        <p class="auth-footer">
            Don't have an account?
            <a href="<?= BASE_URL ?>/auth/register.php">
                Register here
            </a>
        </p>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>