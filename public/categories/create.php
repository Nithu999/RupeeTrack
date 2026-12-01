<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$categoryName = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token. Please refresh the page and try again.');
    }

    $categoryName = trim($_POST['category_name'] ?? '');

    // Validate category name
    if ($categoryName === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($categoryName) > 60) {
        $error = 'Category name cannot exceed 60 characters.';
    } else {

        // Check for duplicate category names
        $stmt = $pdo->prepare("
            SELECT category_id
            FROM categories
            WHERE user_id = :user_id
              AND LOWER(category_name) = LOWER(:category_name)
        ");

        $stmt->execute([
            'user_id' => $userId,
            'category_name' => $categoryName
        ]);

        if ($stmt->fetch()) {
            $error = 'This category already exists.';
        } else {

            try {
                $stmt = $pdo->prepare("
                    INSERT INTO categories (user_id, category_name, is_default)
                    VALUES (:user_id, :category_name, FALSE)
                ");

                $stmt->execute([
                    'user_id' => $userId,
                    'category_name' => $categoryName
                ]);

                set_flash('success', 'Category added successfully!');
                redirect('/categories/index.php');

            } catch (PDOException $e) {
                // Handle a duplicate-name conflict
                if ($e->getCode() === '23505') {
                    $error = 'This category already exists.';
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
    <h1>Add New Category</h1>

    <?php if ($error !== ''): ?>
        <div class="alert error">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <div class="form-group">
            <label for="category_name">Category Name</label>

            <input
                type="text"
                id="category_name"
                name="category_name"
                maxlength="60"
                value="<?= e($categoryName) ?>"
                placeholder="Example: Personal Care"
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Save Category
        </button>

        <a href="<?= BASE_URL ?>/categories/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>