
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();
$errors = [];

$categoriesStmt = $pdo->prepare(
    "SELECT category_id, category_name
     FROM categories
     WHERE user_id = :user_id
     ORDER BY category_name"
);

$categoriesStmt->execute(['user_id' => $userId]);
$categories = $categoriesStmt->fetchAll();

$paymentStmt = $pdo->query(
    "SELECT payment_method_id, method_name
     FROM payment_methods
     ORDER BY method_name"
);

$paymentMethods = $paymentStmt->fetchAll();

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
        $errors[] = 'Enter a valid positive amount with up to two decimal places.';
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

    // Confirm category belongs to the logged-in user
    if (ctype_digit((string) $categoryId)) {

        $checkCategory = $pdo->prepare(
            "SELECT 1 FROM categories
             WHERE category_id = :category_id
             AND user_id = :user_id"
        );

        $checkCategory->execute([
            'category_id' => $categoryId,
            'user_id' => $userId
        ]);

        if (!$checkCategory->fetchColumn()) {
            $errors[] = 'Invalid category selection.';
        }
    }

    // Confirm payment method exists
    if (ctype_digit((string) $paymentId)) {

        $checkPayment = $pdo->prepare(
            "SELECT 1 FROM payment_methods
             WHERE payment_method_id = :payment_id"
        );

        $checkPayment->execute(['payment_id' => $paymentId]);

        if (!$checkPayment->fetchColumn()) {
            $errors[] = 'Invalid payment method.';
        }
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO expenses (
                    user_id,
                    category_id,
                    payment_method_id,
                    amount,
                    description,
                    expense_date
                )
                VALUES (
                    :user_id,
                    :category_id,
                    :payment_id,
                    :amount,
                    :description,
                    :expense_date
                )"
            );

            $stmt->execute([
                'user_id' => $userId,
                'category_id' => $categoryId,
                'payment_id' => $paymentId,
                'amount' => $amount,
                'description' => $description !== '' ? $description : null,
                'expense_date' => $expenseDate
            ]);

            set_flash('success', 'Expense added successfully.');

            redirect('/expenses/index.php');

        } catch (PDOException $e) {

            error_log('Expense creation error: ' . $e->getMessage());

            $errors[] = 'Unable to save expense. Please try again.';
        }
    }
}

$pageTitle = 'Add Expense';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="auth-card">

    <h1>Add Expense</h1>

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
                   value="<?= e($_POST['amount'] ?? '') ?>"
                   required>
        </div>

        <div class="form-group">
            <label>Category</label>

            <select name="category_id" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= e($category['category_id']) ?>"
                        <?= ($_POST['category_id'] ?? '') == $category['category_id']
                            ? 'selected' : '' ?>>
                        <?= e($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Payment Method</label>

            <select name="payment_method_id" required>
                <option value="">Select Payment Method</option>

                <?php foreach ($paymentMethods as $method): ?>
                    <option value="<?= e($method['payment_method_id']) ?>"
                        <?= ($_POST['payment_method_id'] ?? '') == $method['payment_method_id']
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
                   value="<?= e($_POST['description'] ?? '') ?>"
                   placeholder="What did you spend on?">
        </div>

        <div class="form-group">
            <label>Expense Date</label>

            <input type="date"
                   name="expense_date"
                   value="<?= e($_POST['expense_date'] ?? date('Y-m-d')) ?>"
                   required>
        </div>

        <button type="submit" class="btn-primary">
            Save Expense
        </button>

        <a href="<?= BASE_URL ?>/expenses/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
