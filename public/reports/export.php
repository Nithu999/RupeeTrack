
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

// Stop if the selected dates are invalid
if ($dateRange['error'] !== '') {
    http_response_code(400);
    exit($dateRange['error']);
}

$startDate = $dateRange['start'];
$endDate = $dateRange['end'];

$endExclusive = (new DateTimeImmutable($endDate))
    ->modify('+1 day')
    ->format('Y-m-d');


// Protect CSV text fields from spreadsheet formula injection
function safeCsvText(?string $value): string
{
    $value = $value ?? '';

    if (preg_match('/^[\t\r\n ]*[=+\-@]/', $value)) {
        return "'" . $value;
    }

    return $value;
}


// Get all matching expense transactions
$stmt = $pdo->prepare("
    SELECT
        e.expense_date,
        c.category_name,
        e.description,
        p.method_name,
        e.amount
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
");

$stmt->execute([
    'user_id' => $userId,
    'start_date' => $startDate,
    'end_exclusive' => $endExclusive
]);

$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Prepare download filename
$filename = 'RupeeTrack_Report_' . $startDate . '_to_' . $endDate . '.csv';

// Set CSV download headers
header('Content-Type: text/csv; charset=UTF-8');
header(
    'Content-Disposition: attachment; filename="' . $filename . '"'
);
header('Pragma: no-cache');
header('Expires: 0');

// Open output stream
$output = fopen('php://output', 'w');

if ($output === false) {
    http_response_code(500);
    exit('Unable to create CSV export.');
}

// UTF-8 BOM for Excel compatibility
fwrite($output, "\xEF\xBB\xBF");

// CSV report information
fputcsv($output, ['RupeeTrack - Expense Report']);
fputcsv($output, ['Report Period', $startDate . ' to ' . $endDate]);
fputcsv($output, []);

// CSV column headings
fputcsv($output, [
    'Date',
    'Category',
    'Description',
    'Payment Method',
    'Amount (LKR)'
]);

// Write expense transactions
foreach ($transactions as $transaction) {

    fputcsv($output, [
        safeCsvText($transaction['expense_date']),
        safeCsvText($transaction['category_name']),
        safeCsvText($transaction['description']),
        safeCsvText($transaction['method_name']),
        number_format((float) $transaction['amount'], 2, '.', '')
    ]);
}

fclose($output);

exit;
