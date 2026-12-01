
<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$budgetId = $_GET['id'] ?? '';

if (!ctype_digit((string) $budgetId) || (int) $budgetId <= 0) {
    http_response_code(400);
    exit('Invalid budget ID.');
}

$budgetId = (int) $budgetId;

// Find budget belonging to current user
$stmt = $pdo->prepare("
    SELECT budget_id, category_id, budget_amount, budget_month
    FROM budgets
    WHERE budget_id = :budget_id
      AND user_id = :user_id
");

$stmt->execute([
    'budget_id' => $budgetId,
    'user_id' => $userId
]);

$budget = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$budget) {
    http_response_code(404);
    exit('Budget not found.');
}

$categoryId = (string) $budget['category_id'];
$budgetAmount = $budget['budget_amount'];
$budgetMonth = substr($budget['budget_month'], 0, 7);

$error = '';

// Fetch categories belonging to current user
$stmt = $pdo->prepare("
    SELECT category_id, category_name
    FROM categories
    WHERE user_id = :user_id
    ORDER BY category_name ASC
");

$stmt->execute(['user_id' => $userId]);

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    if (!verify_csrf_token()) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $categoryId = $_POST['category_id'] ?? '';
    $budgetAmount = trim($_POST['budget_amount'] ?? '');
    $budgetMonth = $_POST['budget_month'] ?? '';

    // Validate budget amount
    if (
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $budgetAmount)
        || (float) $budgetAmount <= 0
    ) {

        $error = 'Enter a valid budget amount.';

    // Validate category ID
    } elseif (
        !ctype_digit((string) $categoryId)
        || (int) $categoryId <= 0
    ) {

        $error = 'Please select a valid category.';

    // Validate budget month
    } elseif (
        !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $budgetMonth)
        || !DateTime::createFromFormat('!Y-m', $budgetMonth)
        || DateTime::createFromFormat('!Y-m', $budgetMonth)->format('Y-m') !== $budgetMonth
    ) {

        $error = 'Please select a valid month.';

    } else {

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
                    UPDATE budgets
                    SET
                        category_id = :category_id,
                        budget_month = :budget_month,
                        budget_amount = :budget_amount
                    WHERE budget_id = :budget_id
                      AND user_id = :user_id
                ");

                $stmt->execute([
                    'category_id' => $categoryId,
                    'budget_month' => $budgetMonth . '-01',
                    'budget_amount' => $budgetAmount,
                    'budget_id' => $budgetId,
                    'user_id' => $userId
                ]);

                set_flash('success', 'Budget updated successfully!');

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

    <h1>Edit Monthly Budget</h1>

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
            Update Budget
        </button>

        <a href="<?= BASE_URL ?>/budgets/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
