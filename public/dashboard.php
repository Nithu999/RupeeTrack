<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';

requireLogin();

$userId = currentUserId();

$currentMonth = date('Y-m-01');
$nextMonth = date('Y-m-01', strtotime('first day of next month'));
$today = date('Y-m-d');

// 1. Total expenses today
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM expenses
    WHERE user_id = :user_id
      AND expense_date = :today
");

$stmt->execute([
    'user_id' => $userId,
    'today' => $today
]);

$todayExpenses = (float) $stmt->fetchColumn();

// 2. Total expenses this month
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM expenses
    WHERE user_id = :user_id
      AND expense_date >= :month_start
      AND expense_date < :next_month
");

$stmt->execute([
    'user_id' => $userId,
    'month_start' => $currentMonth,
    'next_month' => $nextMonth
]);

$monthlyExpenses = (float) $stmt->fetchColumn();

// 3. Total number of expenses this month
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM expenses
    WHERE user_id = :user_id
      AND expense_date >= :month_start
      AND expense_date < :next_month
");

$stmt->execute([
    'user_id' => $userId,
    'month_start' => $currentMonth,
    'next_month' => $nextMonth
]);

$monthlyExpenseCount = (int) $stmt->fetchColumn();

// 4. Total monthly budgets
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(budget_amount), 0)
    FROM budgets
    WHERE user_id = :user_id
      AND budget_month = :month_start
");

$stmt->execute([
    'user_id' => $userId,
    'month_start' => $currentMonth
]);

$totalBudget = (float) $stmt->fetchColumn();

// 5. Spending against categories that have a budget
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(e.amount), 0)
    FROM expenses e
    INNER JOIN budgets b
        ON b.user_id = e.user_id
       AND b.category_id = e.category_id
       AND b.budget_month = :budget_month
    WHERE e.user_id = :user_id
      AND e.expense_date >= :expense_month_start
      AND e.expense_date < :expense_next_month
");

$stmt->execute([
    'user_id' => $userId,
    'budget_month' => $currentMonth,
    'expense_month_start' => $currentMonth,
    'expense_next_month' => $nextMonth
]);

$budgetedSpending = (float) $stmt->fetchColumn();

$remainingBudget = $totalBudget - $budgetedSpending;

$budgetUsage = $totalBudget > 0
    ? ($budgetedSpending / $totalBudget) * 100
    : 0;

// 6. Category-wise spending this month
$stmt = $pdo->prepare("
    SELECT
        c.category_name,
        COALESCE(SUM(e.amount), 0) AS total_amount
    FROM categories c
    LEFT JOIN expenses e
        ON e.category_id = c.category_id
       AND e.user_id = c.user_id
       AND e.expense_date >= :month_start
       AND e.expense_date < :next_month
    WHERE c.user_id = :user_id
    GROUP BY c.category_id, c.category_name
    HAVING COALESCE(SUM(e.amount), 0) > 0
    ORDER BY total_amount DESC
    LIMIT 6
");

$stmt->execute([
    'user_id' => $userId,
    'month_start' => $currentMonth,
    'next_month' => $nextMonth
]);

$categoryExpenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

$highestCategoryAmount = 0;

foreach ($categoryExpenses as $category) {
    $highestCategoryAmount = max(
        $highestCategoryAmount,
        (float) $category['total_amount']
    );
}

// 7. Monthly spending trend for the last six months
$stmt = $pdo->prepare("
    SELECT
        TO_CHAR(months.month_start, 'Mon YYYY') AS month_label,
        COALESCE(SUM(e.amount), 0) AS total_amount
    FROM generate_series(
        DATE_TRUNC('month', CURRENT_DATE) - INTERVAL '5 months',
        DATE_TRUNC('month', CURRENT_DATE),
        INTERVAL '1 month'
    ) AS months(month_start)
    LEFT JOIN expenses e
        ON e.user_id = :user_id
       AND e.expense_date >= months.month_start
       AND e.expense_date < months.month_start + INTERVAL '1 month'
    GROUP BY months.month_start
    ORDER BY months.month_start
");

$stmt->execute(['user_id' => $userId]);

$monthlyTrends = $stmt->fetchAll(PDO::FETCH_ASSOC);

$highestMonthlyAmount = 0;

foreach ($monthlyTrends as $trend) {
    $highestMonthlyAmount = max(
        $highestMonthlyAmount,
        (float) $trend['total_amount']
    );
}

// 8. Budget progress by category
$stmt = $pdo->prepare("
    SELECT
        b.budget_id,
        b.budget_amount,
        c.category_name,
        COALESCE(SUM(e.amount), 0) AS spent_amount
    FROM budgets b
    INNER JOIN categories c
        ON c.category_id = b.category_id
       AND c.user_id = b.user_id
    LEFT JOIN expenses e
        ON e.user_id = b.user_id
       AND e.category_id = b.category_id
       AND e.expense_date >= b.budget_month
       AND e.expense_date < b.budget_month + INTERVAL '1 month'
    WHERE b.user_id = :user_id
      AND b.budget_month = :month_start
    GROUP BY
        b.budget_id,
        b.budget_amount,
        c.category_name
    ORDER BY c.category_name
");

$stmt->execute([
    'user_id' => $userId,
    'month_start' => $currentMonth
]);

$budgetProgress = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 9. Recent transactions
$stmt = $pdo->prepare("
    SELECT
        e.expense_id,
        e.amount,
        e.description,
        e.expense_date,
        c.category_name,
        p.method_name
    FROM expenses e
    INNER JOIN categories c
        ON c.category_id = e.category_id
       AND c.user_id = e.user_id
    INNER JOIN payment_methods p
        ON p.payment_method_id = e.payment_method_id
    WHERE e.user_id = :user_id
    ORDER BY e.expense_date DESC, e.expense_id DESC
    LIMIT 5
");

$stmt->execute(['user_id' => $userId]);

$recentExpenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">

    <div class="dashboard-heading">
        <div>
            <h1>Dashboard</h1>
            <p>
                Welcome back,
                <?= e($_SESSION['user_name'] ?? 'User') ?>!
            </p>
            <small><?= date('F Y') ?></small>
        </div>

        <a href="<?= BASE_URL ?>/expenses/create.php"
           class="btn-primary">
            + Add Expense
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Today's Expenses</h3>
            <p>Rs. <?= number_format($todayExpenses, 2) ?></p>
        </div>

        <div class="dashboard-card">
            <h3>This Month's Expenses</h3>
            <p>Rs. <?= number_format($monthlyExpenses, 2) ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Monthly Budget</h3>
            <p>Rs. <?= number_format($totalBudget, 2) ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Remaining Budget</h3>
            <p>Rs. <?= number_format($remainingBudget, 2) ?></p>
        </div>

    </div>

    <!-- Monthly Overview -->
    <section class="dashboard-section">

        <h2>Monthly Overview</h2>

        <div class="dashboard-overview">

            <div>
                <h3>Expense Transactions</h3>
                <p><?= $monthlyExpenseCount ?></p>
            </div>

            <div>
                <h3>Budget Usage</h3>
                <p>
                    <?= $totalBudget > 0
                        ? number_format($budgetUsage, 1) . '%'
                        : 'No budget set' ?>
                </p>
            </div>

        </div>

    </section>

    <!-- Category Spending -->
    <section class="dashboard-section">

        <h2>Category-wise Spending</h2>

        <?php if (empty($categoryExpenses)): ?>

            <p>No expenses recorded this month.</p>

        <?php else: ?>

            <?php foreach ($categoryExpenses as $category): ?>

                <?php
                $amount = (float) $category['total_amount'];

                $percentage = $highestCategoryAmount > 0
                    ? ($amount / $highestCategoryAmount) * 100
                    : 0;
                ?>

                <div class="dashboard-bar-item">

                    <div class="dashboard-bar-label">
                        <span><?= e($category['category_name']) ?></span>

                        <strong>
                            Rs. <?= number_format($amount, 2) ?>
                        </strong>
                    </div>

                    <div class="dashboard-bar-background">
                        <div
                            class="dashboard-bar-fill"
                            style="width: <?= $percentage ?>%;">
                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- Monthly Spending Trend -->
    <section class="dashboard-section">

        <h2>Monthly Spending Trend</h2>

        <div class="dashboard-trend">

            <?php foreach ($monthlyTrends as $trend): ?>

                <?php
                $amount = (float) $trend['total_amount'];

                $percentage = $highestMonthlyAmount > 0
                    ? ($amount / $highestMonthlyAmount) * 100
                    : 0;
                ?>

                <div class="dashboard-trend-item">

                    <div class="dashboard-trend-bar-area">

                        <div
                            class="dashboard-trend-bar"
                            style="height: <?= $percentage ?>%;">
                        </div>

                    </div>

                    <strong>
                        <?= number_format($amount, 0) ?>
                    </strong>

                    <small><?= e($trend['month_label']) ?></small>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- Budget Progress -->
    <section class="dashboard-section">

        <h2>Budget Progress</h2>

        <?php if (empty($budgetProgress)): ?>

            <p>No monthly budgets created yet.</p>

            <a href="<?= BASE_URL ?>/budgets/create.php">
                Create a Budget
            </a>

        <?php else: ?>

            <?php foreach ($budgetProgress as $budget): ?>

                <?php
                $budgetAmount = (float) $budget['budget_amount'];
                $spentAmount = (float) $budget['spent_amount'];

                $percentage = $budgetAmount > 0
                    ? ($spentAmount / $budgetAmount) * 100
                    : 0;

                $barWidth = min($percentage, 100);
                ?>

                <div class="dashboard-budget-item">

                    <div class="dashboard-bar-label">

                        <strong>
                            <?= e($budget['category_name']) ?>
                        </strong>

                        <span>
                            Rs. <?= number_format($spentAmount, 2) ?>
                            /
                            Rs. <?= number_format($budgetAmount, 2) ?>
                        </span>

                    </div>

                    <div class="dashboard-bar-background">

                        <div
                            class="dashboard-bar-fill"
                            style="width: <?= $barWidth ?>%;">
                        </div>

                    </div>

                    <small>
                        <?= number_format($percentage, 1) ?>% used

                        <?php if ($percentage > 100): ?>
                            — Over budget!
                        <?php elseif ($percentage >= 80): ?>
                            — Approaching budget limit
                        <?php endif; ?>
                    </small>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- Recent Transactions -->
    <section class="dashboard-section">

        <div class="dashboard-section-heading">
            <h2>Recent Transactions</h2>

            <a href="<?= BASE_URL ?>/expenses/index.php">
                View All
            </a>
        </div>

        <div class="expense-table-wrapper">

            <table class="expense-table">

                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Payment Method</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($recentExpenses)): ?>

                        <tr>
                            <td colspan="5">
                                No transactions found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($recentExpenses as $expense): ?>

                            <tr>

                                <td>
                                    <?= e($expense['expense_date']) ?>
                                </td>

                                <td>
                                    <?= e($expense['category_name']) ?>
                                </td>

                                <td>
                                    <?= e($expense['description'] ?: '-') ?>
                                </td>

                                <td>
                                    <?= e($expense['method_name']) ?>
                                </td>

                                <td>
                                    Rs. <?= number_format(
                                        (float) $expense['amount'],
                                        2
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- Quick Navigation -->
    <section class="dashboard-section">

        <h2>Quick Access</h2>

        <div class="dashboard-links">

            <a href="<?= BASE_URL ?>/expenses/index.php">
                Manage Expenses
            </a>

            <a href="<?= BASE_URL ?>/categories/index.php">
                Manage Categories
            </a>

            <a href="<?= BASE_URL ?>/budgets/index.php">
                Manage Budgets
            </a>

        </div>

    </section>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>