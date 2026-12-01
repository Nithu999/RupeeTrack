<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$error = '';

$categoryId = '';
$budgetAmount = '';
$budgetMonth = date('Y-m');

// Fetch user's categories
$stmt = $pdo->prepare("
    SELECT category_id, category_name
    FROM categories
    WHERE user_id = :user_id
    ORDER BY category_name ASC
");

$stmt->execute(['user_id' => $userId]);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token()) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $categoryId = $_POST['category_id'] ?? '';
    $budgetAmount = trim($_POST['budget_amount'] ?? '');
    $budgetMonth = $_POST['budget_month'] ?? '';

    // Validate amount
    if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $budgetAmount)
        || (float) $budgetAmount <= 0) {

        $error = 'Enter a valid budget amount.';
    }

    // Validate category
    elseif (!ctype_digit((string) $categoryId)
        || (int) $categoryId <= 0) {

        $error = 'Please select a valid category.';
    }

    // Validate month
    elseif (
    !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $budgetMonth)
    || !DateTime::createFromFormat('!Y-m', $budgetMonth)
    || DateTime::createFromFormat('!Y-m', $budgetMonth)->format('Y-m') !== $budgetMonth
) {

    $error = 'Please select a valid month.';

}

    else {

        // Verify category belongs to current user
        $stmt = $pdo->prepare("
            SELECT category_id
            FROM categories
            WHERE category_id = :category_id
              AND user_id = :user_id
        ");

        $stmt->execute([
            'category_id' => $categoryId,
            'user_id' => $userId
        ]);

        if (!$stmt->fetch()) {

            $error = 'Invalid category selected.';

        } else {

            try {

                $stmt = $pdo->prepare("
                    INSERT INTO budgets (
                        user_id,
                        category_id,
                        budget_month,
                        budget_amount
                    )
                    VALUES (
                        :user_id,
                        :category_id,
                        :budget_month,
                        :budget_amount
                    )
                ");

                $stmt->execute([
                    'user_id' => $userId,
                    'category_id' => $categoryId,
                    'budget_month' => $budgetMonth . '-01',
                    'budget_amount' => $budgetAmount
                ]);

                set_flash('success', 'Monthly budget created successfully!');

                redirect('/budgets/index.php?month=' . urlencode($budgetMonth));

            } catch (PDOException $e) {

                if ($e->getCode() === '23505') {
                    $error = 'A budget already exists for this category and month.';
                } else {
                    throw $e;
                }
            }
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="auth-card">

    <h1>Create Monthly Budget</h1>

    <?php if ($error !== ''): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="form-group">

            <label for="category_id">Category</label>

            <select name="category_id" id="category_id" required>

                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>

                    <option
                        value="<?= (int) $category['category_id'] ?>"
                        <?= (string) $categoryId === (string) $category['category_id'] ? 'selected' : '' ?>
                    >
                        <?= e($category['category_name']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="form-group">

            <label for="budget_amount">Budget Amount (Rs.)</label>

            <input
                type="number"
                id="budget_amount"
                name="budget_amount"
                min="0.01"
                max="9999999999.99"
                step="0.01"
                value="<?= e($budgetAmount) ?>"
                placeholder="Example: 10000.00"
                required
            >

        </div>

        <div class="form-group">

            <label for="budget_month">Budget Month</label>

            <input
                type="month"
                id="budget_month"
                name="budget_month"
                value="<?= e($budgetMonth) ?>"
                min="1900-01"
                max="9999-12"
                required
            >

        </div>

        <button type="submit" class="btn-primary">
            Save Budget
        </button>

        <a href="<?= BASE_URL ?>/budgets/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>