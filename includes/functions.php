
<?php

require_once __DIR__ . '/../config/app.php';

// Configure secure session behaviour before starting the session.
if (session_status() === PHP_SESSION_NONE) {

    // Prevent session ID adoption from untrusted sources.
    ini_set('session.use_strict_mode', '1');

    // Only use cookies for session IDs.
    ini_set('session.use_only_cookies', '1');

    // Disable session IDs in URLs.
    ini_set('session.use_trans_sid', '0');

    // Configure session cookie security.
    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}


// Escape output to prevent HTML injection.
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}


// Redirect to another application page.
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}


// Generate CSRF token.
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}


// Verify submitted CSRF token.
function verify_csrf_token(): bool
{
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals(
            $_SESSION['csrf_token'],
            $_POST['csrf_token']
        );
}


// Store a one-time message.
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}


// Retrieve and remove a one-time message.
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $message = $_SESSION['flash'];

    unset($_SESSION['flash']);

    return $message;
}
