<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $csrfToken = $_POST['auth_csrf_token'] ?? null;

    if (!verifyAuthCsrfToken($csrfToken)) {
        http_response_code(403);
        exit('Invalid request. Please try again.');
    }

    // Remove all session data
    $_SESSION = [];

    // Remove the session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destroy the session
    session_destroy();

    // Start a new session for the logout message
    session_start();

    $_SESSION['success_message'] = 'You have successfully logged out.';

    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}

$pageTitle = 'Logout';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="auth-container">

    <div class="auth-card">

        <h1>Logout</h1>

        <p class="auth-subtitle">
            Are you sure you want to log out?
        </p>

        <form method="POST" action="">

            <input
                type="hidden"
                name="auth_csrf_token"
                value="<?= htmlspecialchars(authCsrfToken()) ?>"
            >

            <button type="submit" class="btn-primary">
                Yes, Logout
            </button>

        </form>

        <p class="auth-footer">
            <a href="<?= BASE_URL ?>/">
                Cancel and return home
            </a>
        </p>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>