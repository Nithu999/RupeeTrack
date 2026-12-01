
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

if (!verify_csrf_token()) {
    http_response_code(403);
    exit('Invalid request.');
}

$userId = currentUserId();
$expenseId = $_POST['expense_id'] ?? '';

if (!ctype_digit((string) $expenseId) || (int) $expenseId < 1) {
    http_response_code(400);
    exit('Invalid expense ID.');
}

try {

    $stmt = $pdo->prepare(
        "DELETE FROM expenses
         WHERE expense_id = :expense_id
         AND user_id = :user_id"
    );

    $stmt->execute([
        'expense_id' => $expenseId,
        'user_id' => $userId
    ]);

    if ($stmt->rowCount() === 1) {
        set_flash('success', 'Expense deleted successfully.');
    } else {
        set_flash('error', 'Expense not found or already deleted.');
    }

    redirect('/expenses/index.php');

} catch (PDOException $e) {

    error_log('Expense deletion error: ' . $e->getMessage());

    set_flash('error', 'Unable to delete expense.');

    redirect('/expenses/index.php');
}
