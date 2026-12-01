
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$searchDate = $_GET['date'] ?? '';
$searchCategory = $_GET['category'] ?? '';

$sql = "
    SELECT
        e.expense_id,
        e.amount,
        e.description,
        e.expense_date,
        c.category_name,
        p.method_name
    FROM expenses e
    INNER JOIN categories c
        ON e.category_id = c.category_id
       AND e.user_id = c.user_id
    INNER JOIN payment_methods p
        ON e.payment_method_id = p.payment_method_id
    WHERE e.user_id = :user_id
";

$params = ['user_id' => $userId];

if ($searchDate !== '') {
    $sql .= " AND e.expense_date = :expense_date";
    $params['expense_date'] = $searchDate;
}

if ($searchCategory !== '') {
    $sql .= " AND e.category_id = :category_id";
    $params['category_id'] = $searchCategory;
}

$sql .= " ORDER BY e.expense_date DESC, e.expense_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$expenses = $stmt->fetchAll();

// Get user's categories for the filter
$categoryStmt = $pdo->prepare(
    "SELECT category_id, category_name
     FROM categories
     WHERE user_id = :user_id
     ORDER BY category_name"
);

$categoryStmt->execute(['user_id' => $userId]);
$categories = $categoryStmt->fetchAll();

$total = 0;

foreach ($expenses as $expense) {
    $total += (float) $expense['amount'];
}

$pageTitle = 'My Expenses';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="expense-page">

    <div class="expense-heading">
        <div>
            <h1>My Expenses</h1>
            <p>Manage your personal spending.</p>
        </div>

        <a href="<?= BASE_URL ?>/expenses/create.php"
           class="btn-primary">
            + Add Expense
        </a>
    </div>

    <div class="expense-summary">
        <h3>Total Expenses</h3>
        <h2>Rs. <?= number_format($total, 2) ?></h2>
        <p><?= count($expenses) ?> expense records</p>
    </div>

    <form method="GET" class="expense-filter">

        <div class="form-group">
            <label for="date">Filter by date</label>

            <input
                type="date"
                id="date"
                name="date"
                value="<?= e($searchDate) ?>"
            >
        </div>

        <div class="form-group">
            <label for="category">Filter by category</label>

            <select id="category" name="category">
                <option value="">All Categories</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= e($category['category_id']) ?>"
                        <?= $searchCategory == $category['category_id']
                            ? 'selected' : '' ?>
                    >
                        <?= e($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <button type="submit" class="btn-primary">
            Filter
        </button>

        <a href="<?= BASE_URL ?>/expenses/index.php"
           class="btn-secondary">
            Clear
        </a>

    </form>

    <div class="expense-table-wrapper">

        <table class="expense-table">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Payment</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($expenses)): ?>

                    <tr>
                        <td colspan="6">
                            No expenses found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($expenses as $expense): ?>

                        <tr>
                            <td><?= e($expense['expense_date']) ?></td>

                            <td><?= e($expense['category_name']) ?></td>

                            <td>
                                <?= e($expense['description'] ?? '-') ?>
                            </td>

                            <td><?= e($expense['method_name']) ?></td>

                            <td>
                                Rs. <?= number_format(
                                    (float) $expense['amount'], 2
                                ) ?>
                            </td>

                            <td>
                                <a href="<?= BASE_URL ?>/expenses/edit.php?id=<?= e($expense['expense_id']) ?>">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="<?= BASE_URL ?>/expenses/delete.php"
                                      onsubmit="return confirm('Delete this expense?');"
                                      style="display:inline">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden"
                                           name="expense_id"
                                           value="<?= e($expense['expense_id']) ?>">

                                    <button type="submit"
                                            class="delete-link">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
