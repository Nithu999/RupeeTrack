
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();
$expenseId = $_GET['id'] ?? '';

if (!ctype_digit((string) $expenseId) || (int) $expenseId < 1) {
    http_response_code(400);
    exit('Invalid expense ID.');
}

// Retrieve only this user's expense
$stmt = $pdo->prepare(
    "SELECT * FROM expenses
     WHERE expense_id = :expense_id
     AND user_id = :user_id"
);

$stmt->execute([
    'expense_id' => $expenseId,
    'user_id' => $userId
]);

$expense = $stmt->fetch();

if (!$expense) {
    http_response_code(404);
    exit('Expense not found.');
}

// Retrieve user's categories
$stmt = $pdo->prepare(
    "SELECT category_id, category_name
     FROM categories
     WHERE user_id = :user_id
     ORDER BY category_name"
);

$stmt->execute(['user_id' => $userId]);
$categories = $stmt->fetchAll();

// Retrieve payment methods
$paymentMethods = $pdo->query(
    "SELECT payment_method_id, method_name
     FROM payment_methods ORDER BY method_name"
)->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token()) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $amount = trim($_POST['amount'] ?? '');
    $categoryId = $_POST['category_id'] ?? '';
    $paymentId = $_POST['payment_method_id'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $expenseDate = $_POST['expense_date'] ?? '';

    if (
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount)
        || (float) $amount <= 0
    ) {
        $errors[] = 'Enter a valid positive amount.';
    }

    if (!ctype_digit((string) $categoryId)) {
        $errors[] = 'Select a valid category.';
    }

    if (!ctype_digit((string) $paymentId)) {
        $errors[] = 'Select a valid payment method.';
    }

    if (strlen($description) > 500) {
        $errors[] = 'Description cannot exceed 500 characters.';
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $expenseDate);

    if (!$dateObject || $dateObject->format('Y-m-d') !== $expenseDate) {
        $errors[] = 'Select a valid expense date.';
    }

    if (ctype_digit((string) $categoryId)) {

        $check = $pdo->prepare(
            "SELECT 1 FROM categories
             WHERE category_id = :category_id
             AND user_id = :user_id"
        );

        $check->execute([
            'category_id' => $categoryId,
            'user_id' => $userId
        ]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Invalid category selection.';
        }
    }

    if (ctype_digit((string) $paymentId)) {

        $check = $pdo->prepare(
            "SELECT 1 FROM payment_methods
             WHERE payment_method_id = :payment_id"
        );

        $check->execute(['payment_id' => $paymentId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Invalid payment method.';
        }
    }

    if (empty($errors)) {

        try {

            $update = $pdo->prepare(
                "UPDATE expenses
                 SET category_id = :category_id,
                     payment_method_id = :payment_id,
                     amount = :amount,
                     description = :description,
                     expense_date = :expense_date,
                     updated_at = CURRENT_TIMESTAMP
                 WHERE expense_id = :expense_id
                   AND user_id = :user_id"
            );

            $update->execute([
                'category_id' => $categoryId,
                'payment_id' => $paymentId,
                'amount' => $amount,
                'description' => $description !== '' ? $description : null,
                'expense_date' => $expenseDate,
                'expense_id' => $expenseId,
                'user_id' => $userId
            ]);

            set_flash('success', 'Expense updated successfully.');

            redirect('/expenses/index.php');

        } catch (PDOException $e) {

            error_log('Expense update error: ' . $e->getMessage());

            $errors[] = 'Unable to update expense.';
        }
    }
}

$pageTitle = 'Edit Expense';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="auth-card">

    <h1>Edit Expense</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label>Amount (Rs.)</label>

            <input type="number"
                   name="amount"
                   min="0.01"
                   max="9999999999.99"
                   step="0.01"
                   value="<?= e($_POST['amount'] ?? $expense['amount']) ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Category</label>

            <select name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['category_id']) ?>"
                        <?= ($_POST['category_id'] ?? $expense['category_id']) == $category['category_id']
                            ? 'selected' : '' ?>>
                        <?= e($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Payment Method</label>

            <select name="payment_method_id" required>
                <?php foreach ($paymentMethods as $method): ?>
                    <option value="<?= e($method['payment_method_id']) ?>"
                        <?= ($_POST['payment_method_id'] ?? $expense['payment_method_id']) == $method['payment_method_id']
                            ? 'selected' : '' ?>>
                        <?= e($method['method_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>

            <input type="text"
                   name="description"
                   maxlength="500"
                   value="<?= e($_POST['description'] ?? $expense['description']) ?>">
        </div>

        <div class="form-group">
            <label>Expense Date</label>

            <input type="date"
                   name="expense_date"
                   value="<?= e($_POST['expense_date'] ?? $expense['expense_date']) ?>"
                   required>
        </div>

        <button type="submit" class="btn-primary">
            Update Expense
        </button>

        <a href="<?= BASE_URL ?>/expenses/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
