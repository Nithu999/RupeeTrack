<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

// Selected month (default: current month)
$selectedMonth = $_GET['month'] ?? date('Y-m');

if (!preg_match('/^(19|[2-9][0-9])\d{2}-(0[1-9]|1[0-2])$/', $selectedMonth)) {
    $selectedMonth = date('Y-m');
}

$budgetMonth = $selectedMonth . '-01';

// Fetch budgets and calculate spending
$stmt = $pdo->prepare("
    SELECT
        b.budget_id,
        b.budget_amount,
        b.budget_month,
        c.category_name,

        COALESCE((
            SELECT SUM(e.amount)
            FROM expenses e
            WHERE e.user_id = b.user_id
              AND e.category_id = b.category_id
              AND e.expense_date >= b.budget_month
              AND e.expense_date < b.budget_month + INTERVAL '1 month'
        ), 0) AS spent_amount

    FROM budgets b

    JOIN categories c
      ON c.category_id = b.category_id
     AND c.user_id = b.user_id

    WHERE b.user_id = :user_id
      AND b.budget_month = :budget_month

    ORDER BY c.category_name ASC
");

$stmt->execute([
    'user_id' => $userId,
    'budget_month' => $budgetMonth
]);

$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalBudget = 0;
$totalSpent = 0;

foreach ($budgets as $budget) {
    $totalBudget += (float) $budget['budget_amount'];
    $totalSpent += (float) $budget['spent_amount'];
}

$totalRemaining = $totalBudget - $totalSpent;

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="expense-page">

    <div class="expense-heading">
        <h1>Monthly Budgets</h1>

        <a href="<?= BASE_URL ?>/budgets/create.php"
           class="btn-primary">
            + Create Budget
        </a>
    </div>

    <form method="GET" class="expense-filter">

        <div class="form-group">
            <label for="month">Select Month</label>

            <input
                type="month"
                id="month"
                name="month"
                value="<?= e($selectedMonth) ?>"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Filter
        </button>

    </form>

    <div class="expense-summary">

        <div>
            <h3>Total Budget</h3>
            <p>Rs. <?= number_format($totalBudget, 2) ?></p>
        </div>

        <div>
            <h3>Total Spent</h3>
            <p>Rs. <?= number_format($totalSpent, 2) ?></p>
        </div>

        <div>
            <h3>Remaining</h3>
            <p>Rs. <?= number_format($totalRemaining, 2) ?></p>
        </div>

    </div>

    <div class="expense-table-wrapper">

        <table class="expense-table">

            <thead>
                <tr>
                    <th>Category</th>
                    <th>Budget</th>
                    <th>Spent</th>
                    <th>Remaining</th>
                    <th>Usage</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($budgets)): ?>

                    <tr>
                        <td colspan="6">
                            No budgets found for this month.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($budgets as $budget): ?>

                        <?php
                        $budgetAmount = (float) $budget['budget_amount'];
                        $spentAmount = (float) $budget['spent_amount'];

                        $remaining = $budgetAmount - $spentAmount;

                        $percentage = $budgetAmount > 0
                            ? ($spentAmount / $budgetAmount) * 100
                            : 0;
                        ?>

                        <tr>

                            <td>
                                <?= e($budget['category_name']) ?>
                            </td>

                            <td>
                                Rs. <?= number_format($budgetAmount, 2) ?>
                            </td>

                            <td>
                                Rs. <?= number_format($spentAmount, 2) ?>
                            </td>

                            <td>
                                Rs. <?= number_format($remaining, 2) ?>
                            </td>

                            <td>
                                <?= number_format($percentage, 1) ?>%

                                <?php if ($percentage > 100): ?>
                                    <strong>Over budget!</strong>
                                <?php elseif ($percentage >= 80): ?>
                                    <strong>Warning</strong>
                                <?php endif; ?>

                            </td>

                            <td>

                                <a href="<?= BASE_URL ?>/budgets/edit.php?id=<?= (int) $budget['budget_id'] ?>">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="<?= BASE_URL ?>/budgets/delete.php"
                                    style="display:inline;"
                                    onsubmit="return confirm('Delete this budget?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(csrf_token()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="budget_id"
                                        value="<?= (int) $budget['budget_id'] ?>"
                                    >

                                    <button type="submit" class="delete-link">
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

    <p>
        <a href="<?= BASE_URL ?>/index.php">
            Back to Dashboard
        </a>
    </p>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>