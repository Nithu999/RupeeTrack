<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$categoryId = $_GET['id'] ?? '';

if (!ctype_digit((string) $categoryId) || (int) $categoryId <= 0) {
    http_response_code(400);
    exit('Invalid category ID.');
}

$categoryId = (int) $categoryId;

// Find category belonging to current user
$stmt = $pdo->prepare("
    SELECT category_id, category_name, is_default
    FROM categories
    WHERE category_id = :category_id
      AND user_id = :user_id
");

$stmt->execute([
    'category_id' => $categoryId,
    'user_id' => $userId
]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    http_response_code(404);
    exit('Category not found.');
}

// Protect default categories
if ($category['is_default']) {
    exit('Default categories cannot be edited.');
}

$categoryName = $category['category_name'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $categoryName = trim($_POST['category_name'] ?? '');

    if ($categoryName === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($categoryName) > 60) {
        $error = 'Category name cannot exceed 60 characters.';
    } else {

        // Check duplicate names, excluding current category
        $stmt = $pdo->prepare("
            SELECT category_id
            FROM categories
            WHERE user_id = :user_id
              AND LOWER(category_name) = LOWER(:category_name)
              AND category_id <> :category_id
        ");

        $stmt->execute([
            'user_id' => $userId,
            'category_name' => $categoryName,
            'category_id' => $categoryId
        ]);

        if ($stmt->fetch()) {
            $error = 'Another category already uses this name.';
        } else {

            try {
                $stmt = $pdo->prepare("
                    UPDATE categories
                    SET category_name = :category_name
                    WHERE category_id = :category_id
                      AND user_id = :user_id
                      AND is_default = FALSE
                ");

                $stmt->execute([
                    'category_name' => $categoryName,
                    'category_id' => $categoryId,
                    'user_id' => $userId
                ]);

                set_flash('success', 'Category updated successfully!');
                redirect('/categories/index.php');

            } catch (PDOException $e) {
                if ($e->getCode() === '23505') {
                    $error = 'Another category already uses this name.';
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
    <h1>Edit Category</h1>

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
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Update Category
        </button>

        <a href="<?= BASE_URL ?>/categories/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?><?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$categoryId = $_GET['id'] ?? '';

if (!ctype_digit((string) $categoryId) || (int) $categoryId <= 0) {
    http_response_code(400);
    exit('Invalid category ID.');
}

$categoryId = (int) $categoryId;

// Find category belonging to current user
$stmt = $pdo->prepare("
    SELECT category_id, category_name, is_default
    FROM categories
    WHERE category_id = :category_id
      AND user_id = :user_id
");

$stmt->execute([
    'category_id' => $categoryId,
    'user_id' => $userId
]);

$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    http_response_code(404);
    exit('Category not found.');
}

// Protect default categories
if ($category['is_default']) {
    exit('Default categories cannot be edited.');
}

$categoryName = $category['category_name'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $categoryName = trim($_POST['category_name'] ?? '');

    if ($categoryName === '') {
        $error = 'Category name is required.';
    } elseif (mb_strlen($categoryName) > 60) {
        $error = 'Category name cannot exceed 60 characters.';
    } else {

        // Check duplicate names, excluding current category
        $stmt = $pdo->prepare("
            SELECT category_id
            FROM categories
            WHERE user_id = :user_id
              AND LOWER(category_name) = LOWER(:category_name)
              AND category_id <> :category_id
        ");

        $stmt->execute([
            'user_id' => $userId,
            'category_name' => $categoryName,
            'category_id' => $categoryId
        ]);

        if ($stmt->fetch()) {
            $error = 'Another category already uses this name.';
        } else {

            try {
                $stmt = $pdo->prepare("
                    UPDATE categories
                    SET category_name = :category_name
                    WHERE category_id = :category_id
                      AND user_id = :user_id
                      AND is_default = FALSE
                ");

                $stmt->execute([
                    'category_name' => $categoryName,
                    'category_id' => $categoryId,
                    'user_id' => $userId
                ]);

                set_flash('success', 'Category updated successfully!');
                redirect('/categories/index.php');

            } catch (PDOException $e) {
                if ($e->getCode() === '23505') {
                    $error = 'Another category already uses this name.';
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
    <h1>Edit Category</h1>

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
                required
            >
        </div>

        <button type="submit" class="btn-primary">
            Update Category
        </button>

        <a href="<?= BASE_URL ?>/categories/index.php"
           class="btn-secondary">
            Cancel
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>