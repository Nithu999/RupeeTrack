
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

redirectIfLoggedIn();

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Verify CSRF token
    if (!verifyAuthCsrfToken($_POST['auth_csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please refresh the page and try again.';
    } else {

        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        // 2. Validate input
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!is_string($password) || $password === '') {
            $errors[] = 'Please enter your password.';
        }

        if (empty($errors)) {

            // 3. Identify the login attempt
            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

            // Keep values within database column limits
            $email = substr($email, 0, 255);
            $ipAddress = substr($ipAddress, 0, 45);

            try {

                // 4. Remove attempts older than 15 minutes
                $cleanup = $pdo->prepare("
                    DELETE FROM login_attempts
                    WHERE attempted_at < CURRENT_TIMESTAMP - INTERVAL '15 minutes'
                ");
                $cleanup->execute();

                // 5. Count recent failed attempts
                $attemptQuery = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM login_attempts
                    WHERE LOWER(email) = LOWER(:email)
                    AND ip_address = :ip_address
                    AND attempted_at >= CURRENT_TIMESTAMP - INTERVAL '15 minutes'
                ");

                $attemptQuery->execute([
                    ':email' => $email,
                    ':ip_address' => $ipAddress
                ]);

                $attemptCount = (int) $attemptQuery->fetchColumn();

                // 6. Block after five failed attempts
                if ($attemptCount >= 5) {

                    $errors[] = 'Too many failed login attempts. Please try again after 15 minutes.';

                } else {

                    // 7. Find the user
                    $stmt = $pdo->prepare("
                        SELECT user_id, full_name, email, password_hash
                        FROM users
                        WHERE LOWER(email) = LOWER(:email)
                        LIMIT 1
                    ");

                    $stmt->execute([
                        ':email' => $email
                    ]);

                    $user = $stmt->fetch(PDO::FETCH_ASSOC);

                    // 8. Verify password
                    if ($user && password_verify($password, $user['password_hash'])) {

                        // Successful login: clear previous failed attempts
                        $deleteAttempts = $pdo->prepare("
                            DELETE FROM login_attempts
                            WHERE LOWER(email) = LOWER(:email)
                            AND ip_address = :ip_address
                        ");

                        $deleteAttempts->execute([
                            ':email' => $email,
                            ':ip_address' => $ipAddress
                        ]);

                        // Regenerate session ID
                        session_regenerate_id(true);

                        // Store authenticated user information
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['user_email'] = $user['email'];

                        // Rotate authentication CSRF token
                        unset($_SESSION['auth_csrf_token']);

                        // Redirect to dashboard
                        redirect('/dashboard.php');

                    } else {

                        // 9. Record failed login attempt
                        $insertAttempt = $pdo->prepare("
                            INSERT INTO login_attempts (email, ip_address)
                            VALUES (:email, :ip_address)
                        ");

                        $insertAttempt->execute([
                            ':email' => $email,
                            ':ip_address' => $ipAddress
                        ]);

                        $errors[] = 'Invalid email address or password.';
                    }
                }

            } catch (PDOException $e) {

                error_log('Login database error: ' . $e->getMessage());

                $errors[] = 'Unable to process your login right now. Please try again later.';
            }
        }
    }
}

?>

<?php require_once __DIR__ . '/../../includes/header.php'; ?>

<div class="auth-container">

    <div class="auth-card">

        <h2>Login to RupeeTrack</h2>
        <?php if (!empty($_SESSION['success_message'])): ?>

    <div class="alert success">
        <?= e($_SESSION['success_message']) ?>
    </div>

    <?php unset($_SESSION['success_message']); ?>

<?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <input
                type="hidden"
                name="auth_csrf_token"
                value="<?= e(authCsrfToken()) ?>"
            >

            <div class="form-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($email) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="<?= BASE_URL ?>/auth/register.php">Register here</a>
        </p>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
