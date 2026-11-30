<?php

require_once __DIR__ . '/functions.php';

/**
 * Check whether a user is logged in.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get the currently logged-in user's ID.
 */
function currentUserId(): ?int
{
    return isLoggedIn() ? (int) $_SESSION['user_id'] : null;
}

/**
 * Protect pages that require authentication.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * Redirect logged-in users away from guest-only pages.
 */
function redirectIfLoggedIn(): void
{
    if (isLoggedIn()) {
        header('Location: ' . BASE_URL . '/');
        exit;
    }
}

/**
 * Generate a CSRF token.
 */
function authCsrfToken(): string
{
    if (empty($_SESSION['auth_csrf_token'])) {
        $_SESSION['auth_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['auth_csrf_token'];
}

/**
 * Verify a submitted CSRF token.
 */
function verifyAuthCsrfToken(?string $token): bool
{
    return isset($_SESSION['auth_csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['auth_csrf_token'], $token);
}