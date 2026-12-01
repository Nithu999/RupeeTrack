
<?php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/report_helpers.php';

requireLogin();

$userId = currentUserId();

// Get selected report filters
$period = $_GET['period'] ?? 'monthly';
$startInput = $_GET['start_date'] ?? '';
$endInput = $_GET['end_date'] ?? '';

// Calculate report date range
$dateRange = getReportDateRange(
    $period,
    $startInput,
    $endInput
);

$error = $dateRange['error'];
$startDate = $dateRange['start'];
$endDate = $dateRange['end'];

// Initialize report variables
$totalExpenses = 0;
$transactionCount = 0;
$averageExpense = 0;

$categoryReports = [];
$paymentReports = [];
$transactions = [];

$highestCategoryAmount = 0;

// Generate report only if dates are valid
if ($error === '') {

    // Exclusive end date for SQL filtering
    $endExclusive = (new DateTimeImmutable($endDate))
        ->modify('+1 day')
        ->format('Y-m-d');

    // 1. Expense summary
    $stmt = $pdo->prepare("
        SELECT
            COALESCE(SUM(amount), 0) AS total_expenses,
            COUNT(*) AS transaction_count,
            COALESCE(AVG(amount), 0) AS average_expense
        FROM expenses
        WHERE user_id = :user_id
          AND expense_date >= :start_date
          AND expense_date < :end_exclusive
    ");

    $stmt->execute([
        'user_id' => $userId,
        'start_date' => $startDate,
        'end_exclusive' => $endExclusive
    ]);

    $summary = $stmt->fetch(PDO::FETCH_ASSOC);

    $totalExpenses = (float) $summary['total_expenses'];
    $transactionCount = (int) $summary['transaction_count'];
    $averageExpense = (float) $summary['average_expense'];


    // 2. Category-wise spending
    $stmt = $pdo->prepare("
        SELECT
            c.category_name,
            SUM(e.amount) AS total_amount,
            COUNT(e.expense_id) AS transaction_count
        FROM expenses e
        INNER JOIN categories c
            ON c.category_id = e.category_id
           AND c.user_id = e.user_id
        WHERE e.user_id = :user_id
          AND e.expense_date >= :start_date
          AND e.expense_date < :end_exclusive
        GROUP BY c.category_id, c.category_name
        ORDER BY total_amount DESC
    ");

    $stmt->execute([
        'user_id' => $userId,
        'start_date' => $startDate,
        'end_exclusive' => $endExclusive
    ]);

    $categoryReports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($categoryReports as $category) {

        $highestCategoryAmount = max(
            $highestCategoryAmount,
            (float) $category['total_amount']
        );
    }


    // 3. Payment method breakdown
    $stmt = $pdo->prepare("
        SELECT
            p.method_name,
            SUM(e.amount) AS total_amount,
            COUNT(e.expense_id) AS transaction_count
        FROM expenses e
        INNER JOIN payment_methods p
            ON p.payment_method_id = e.payment_method_id
        WHERE e.user_id = :user_id
          AND e.expense_date >= :start_date
          AND e.expense_date < :end_exclusive
        GROUP BY p.payment_method_id, p.method_name
        ORDER BY total_amount DESC
    ");

    $stmt->execute([
        'user_id' => $userId,
        'start_date' => $startDate,
        'end_exclusive' => $endExclusive
    ]);

    $paymentReports = $stmt->fetchAll(PDO::FETCH_ASSOC);


    // 4. Expense transactions
    $stmt = $pdo->prepare("
        SELECT
            e.expense_id,
            e.expense_date,
            e.amount,
            e.description,
            c.category_name,
            p.method_name
        FROM expenses e
        INNER JOIN categories c
            ON c.category_id = e.category_id
           AND c.user_id = e.user_id
        INNER JOIN payment_methods p
            ON p.payment_method_id = e.payment_method_id
        WHERE e.user_id = :user_id
          AND e.expense_date >= :start_date
          AND e.expense_date < :end_exclusive
        ORDER BY e.expense_date DESC, e.expense_id DESC
        LIMIT 100
    ");

    $stmt->execute([
        'user_id' => $userId,
        'start_date' => $startDate,
        'end_exclusive' => $endExclusive
    ]);

    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="expense-page">

    <div class="expense-heading">

        <div>
            <h1>Reports & Analytics</h1>
            <p>Understand your spending patterns.</p>
        </div>

        <?php if ($error === ''): ?>

            <a
                href="<?= BASE_URL ?>/reports/export.php?<?= e(http_build_query([
                    'period' => $period,
                    'start_date' => $startInput,
                    'end_date' => $endInput
                ])) ?>"
                class="btn-primary"
            >
                Export CSV
            </a>

        <?php endif; ?>

    </div>


    <!-- Report Filters -->
    <section class="report-section">

        <h2>Select Report Period</h2>

        <form
            method="GET"
            action="<?= BASE_URL ?>/reports/index.php"
            class="report-filter"
        >

            <div class="form-group">

                <label for="period">Report Type</label>

                <select name="period" id="period">

                    <option
                        value="daily"
                        <?= $period === 'daily' ? 'selected' : '' ?>
                    >
                        Daily
                    </option>

                    <option
                        value="weekly"
                        <?= $period === 'weekly' ? 'selected' : '' ?>
                    >
                        Weekly
                    </option>

                    <option
                        value="monthly"
                        <?= $period === 'monthly' ? 'selected' : '' ?>
                    >
                        Monthly
                    </option>

                    <option
                        value="custom"
                        <?= $period === 'custom' ? 'selected' : '' ?>
                    >
                        Custom Date Range
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label for="start_date">Start Date</label>

                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="<?= e($startInput) ?>"
                    <?= $period === 'custom' ? 'required' : '' ?>
                >

            </div>


            <div class="form-group">

                <label for="end_date">End Date</label>

                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="<?= e($endInput) ?>"
                    <?= $period === 'custom' ? 'required' : '' ?>
                >

            </div>


            <button type="submit" class="btn-primary">
                Generate Report
            </button>

        </form>


        <?php if ($error === ''): ?>

            <p>
                Report period:

                <strong>
                    <?= e($startDate) ?> to <?= e($endDate) ?>
                </strong>
            </p>

        <?php endif; ?>

    </section>


    <?php if ($error !== ''): ?>

        <div class="alert error">
            <?= e($error) ?>
        </div>

    <?php else: ?>


        <!-- Summary Cards -->
        <div class="dashboard-cards">

            <div class="dashboard-card">

                <h3>Total Expenses</h3>

                <p>
                    Rs. <?= number_format($totalExpenses, 2) ?>
                </p>

            </div>


            <div class="dashboard-card">

                <h3>Transactions</h3>

                <p>
                    <?= $transactionCount ?>
                </p>

            </div>


            <div class="dashboard-card">

                <h3>Average Expense</h3>

                <p>
                    Rs. <?= number_format($averageExpense, 2) ?>
                </p>

            </div>

        </div>


        <!-- Category-wise Spending -->
        <section class="report-section">

            <h2>Category-wise Spending</h2>

            <?php if (empty($categoryReports)): ?>

                <p>No expense records found for this period.</p>

            <?php else: ?>

                <?php foreach ($categoryReports as $category): ?>

                    <?php

                    $amount = (float) $category['total_amount'];

                    $percentage = $highestCategoryAmount > 0
                        ? ($amount / $highestCategoryAmount) * 100
                        : 0;

                    $share = $totalExpenses > 0
                        ? ($amount / $totalExpenses) * 100
                        : 0;

                    ?>

                    <div class="report-bar-item">

                        <div class="dashboard-bar-label">

                            <strong>
                                <?= e($category['category_name']) ?>
                            </strong>

                            <span>
                                Rs. <?= number_format($amount, 2) ?>
                                (<?= number_format($share, 1) ?>%)
                            </span>

                        </div>


                        <div class="dashboard-bar-background">

                            <div
                                class="dashboard-bar-fill"
                                style="width: <?= $percentage ?>%;"
                            ></div>

                        </div>


                        <small>
                            <?= (int) $category['transaction_count'] ?>
                            transactions
                        </small>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>


        <!-- Payment Method Breakdown -->
        <section class="report-section">

            <h2>Payment Method Breakdown</h2>

            <div class="expense-table-wrapper">

                <table class="expense-table">

                    <thead>

                        <tr>
                            <th>Payment Method</th>
                            <th>Transactions</th>
                            <th>Total Amount</th>
                            <th>Percentage</th>
                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($paymentReports)): ?>

                            <tr>
                                <td colspan="4">
                                    No payment data available.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($paymentReports as $payment): ?>

                                <?php

                                $paymentAmount = (float) $payment['total_amount'];

                                $paymentPercentage = $totalExpenses > 0
                                    ? ($paymentAmount / $totalExpenses) * 100
                                    : 0;

                                ?>

                                <tr>

                                    <td>
                                        <?= e($payment['method_name']) ?>
                                    </td>

                                    <td>
                                        <?= (int) $payment['transaction_count'] ?>
                                    </td>

                                    <td>
                                        Rs. <?= number_format($paymentAmount, 2) ?>
                                    </td>

                                    <td>
                                        <?= number_format($paymentPercentage, 1) ?>%
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- Expense Transactions -->
        <section class="report-section">

            <h2>Expense Transactions</h2>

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

                        <?php if (empty($transactions)): ?>

                            <tr>
                                <td colspan="5">
                                    No transactions found.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($transactions as $transaction): ?>

                                <tr>

                                    <td>
                                        <?= e($transaction['expense_date']) ?>
                                    </td>

                                    <td>
                                        <?= e($transaction['category_name']) ?>
                                    </td>

                                    <td>
                                        <?= e($transaction['description'] ?: '-') ?>
                                    </td>

                                    <td>
                                        <?= e($transaction['method_name']) ?>
                                    </td>

                                    <td>
                                        Rs. <?= number_format(
                                            (float) $transaction['amount'],
                                            2
                                        ) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <?php if ($transactionCount > 100): ?>

                <p>
                    Showing the latest 100 transactions.
                    Export CSV to get all <?= $transactionCount ?> records.
                </p>

            <?php endif; ?>

        </section>


    <?php endif; ?>


    <p>
        <a href="<?= BASE_URL ?>/dashboard.php">
            Back to Dashboard
        </a>
    </p>

</div>


<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
