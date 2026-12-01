<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireLogin();

$userId = currentUserId();

$stmt = $pdo->prepare("
    SELECT category_id, category_name, is_default
    FROM categories
    WHERE user_id = :user_id
    ORDER BY is_default DESC, category_name ASC
");

$stmt->execute(['user_id' => $userId]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="expense-page">

    <div class="expense-heading">
        <h1>My Categories</h1>

        <a href="<?= BASE_URL ?>/categories/create.php"
           class="btn-primary">
            + Add Category
        </a>
    </div>

    <div class="expense-table-wrapper">
        <table class="expense-table">

            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="3">No categories found.</td>
                    </tr>
                <?php else: ?>

                    <?php foreach ($categories as $category): ?>
                        <tr>

                            <td>
                                <?= e($category['category_name']) ?>
                            </td>

                            <td>
                                <?= $category['is_default']
                                    ? 'Default'
                                    : 'Custom' ?>
                            </td>

                            <td>

                                <?php if (!$category['is_default']): ?>

                                    <a href="<?= BASE_URL ?>/categories/edit.php?id=<?= (int) $category['category_id'] ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="<?= BASE_URL ?>/categories/delete.php"
                                          style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this category?');">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= e(csrf_token()) ?>">

                                        <input type="hidden"
                                               name="category_id"
                                               value="<?= (int) $category['category_id'] ?>">

                                        <button type="submit"
                                                class="delete-link">
                                            Delete
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span>Protected</span>

                                <?php endif; ?>

                            </td>

                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>
    </div>

    <p>
        <a href="<?= BASE_URL ?>/expenses/index.php">
            Back to Expenses
        </a>
    </p>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>