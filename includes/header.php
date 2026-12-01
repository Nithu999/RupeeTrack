
<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/../assets/css/style.css">
</head>

<body>

<header class="site-header">
    <div class="container">
        <a class="brand" href="<?= BASE_URL ?>/index.php">
            RupeeTrack
        </a>

        <nav>
            <a href="<?= BASE_URL ?>/auth/login.php">Login</a>
            <a href="<?= BASE_URL ?>/auth/register.php">Register</a>
        </nav>
    </div>
</header>

<main class="container">

<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
