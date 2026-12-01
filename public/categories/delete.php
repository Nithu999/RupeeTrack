<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit('Invalid security token.');
}

$userId = currentUserId();
$categoryId = $_POST['category_id'] ?? '';

if (!ctype_digit((string) $categoryId) || (int) $categoryId <= 0) {
    http_response_code(400);
    exit('Invalid category ID.');
}

$categoryId = (int) $categoryId;

// Find category belonging to current user
$stmt = $pdo->prepare("
    SELECT category_id, category_name, is_default
    FROM categories
    WHERE category_id = :category_id
      AND user_id = :user_id
");

$stmt->execute([
    'category_id' => $categoryId,
    'user_id' => $userId
]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    set_flash('error', 'Category not found.');
    redirect('/categories/index.php');
}

// Default categories cannot be deleted
if ($category['is_default']) {
    set_flash('error', 'Default categories cannot be deleted.');
    redirect('/categories/index.php');
}

try {

    // Check whether category is used by expenses
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM expenses
        WHERE category_id = :category_id
          AND user_id = :user_id
    ");

    $stmt->execute([
        'category_id' => $categoryId,
        'user_id' => $userId
    ]);

    $expenseCount = (int) $stmt->fetchColumn();

    // Check whether category is used by budgets
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM budgets
        WHERE category_id = :category_id
          AND user_id = :user_id
    ");

    $stmt->execute([
        'category_id' => $categoryId,
        'user_id' => $userId
    ]);

    $budgetCount = (int) $stmt->fetchColumn();

    if ($expenseCount > 0 || $budgetCount > 0) {
        set_flash(
            'error',
            'This category is already used by expenses or budgets and cannot be deleted.'
        );

        redirect('/categories/index.php');
    }

    // Delete only the current user's custom category
    $stmt = $pdo->prepare("
        DELETE FROM categories
        WHERE category_id = :category_id
          AND user_id = :user_id
          AND is_default = FALSE
    ");

    $stmt->execute([
        'category_id' => $categoryId,
        'user_id' => $userId
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Category deleted successfully!');
    } else {
        set_flash('error', 'Category could not be deleted.');
    }

} catch (PDOException $e) {

    // PostgreSQL foreign key violation
    if ($e->getCode() === '23503') {
        set_flash(
            'error',
            'This category is being used and cannot be deleted.'
        );
    } else {
        throw $e;
    }
}

redirect('/categories/index.php');