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

$budgetId = $_POST['budget_id'] ?? '';

if (!ctype_digit((string) $budgetId) || (int) $budgetId <= 0) {
    http_response_code(400);
    exit('Invalid budget ID.');
}

$stmt = $pdo->prepare("
    DELETE FROM budgets
    WHERE budget_id = :budget_id
      AND user_id = :user_id
");

$stmt->execute([
    'budget_id' => (int) $budgetId,
    'user_id' => $userId
]);

if ($stmt->rowCount() > 0) {
    set_flash('success', 'Budget deleted successfully!');
} else {
    set_flash('error', 'Budget not found.');
}

redirect('/budgets/index.php');