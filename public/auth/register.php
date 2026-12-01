
<?php

require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF protection
    if (!verify_csrf_token()) {
        set_flash('error', 'Invalid request. Please try again.');
        redirect('/auth/register.php');
    }

    // Collect form data safely
    $fullName = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $errors = [];

    // Validate input types
    if (
        !is_string($fullName) ||
        !is_string($email) ||
        !is_string($password) ||
        !is_string($confirmPassword)
    ) {
        $errors[] = 'Invalid form data. Please try again.';
    } else {

        // Validate full name
        if (
            $fullName === '' ||
            mb_strlen($fullName) > 100
        ) {
            $errors[] = 'Enter a valid full name (maximum 100 characters).';
        }

        // Validate email
        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 255
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        // Validate password
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must contain at least 8 characters.';
        }

        if (strlen($password) > 4096) {
            $errors[] = 'Password is too long.';
        }

        // Confirm password
        if ($password !== $confirmPassword) {
            $errors[] = 'Passwords do not match.';
        }
    }

    // Return validation errors
    if (!empty($errors)) {

        $_SESSION['registration_errors'] = $errors;
        $_SESSION['old_name'] = is_string($fullName) ? $fullName : '';
        $_SESSION['old_email'] = is_string($email) ? $email : '';

        redirect('/auth/register.php');
    }

    $pdo = null;

    try {

        // Connect to database
        $pdo = require __DIR__ . '/../../config/database.php';

        // Start database transaction
        $pdo->beginTransaction();

        // Check for existing email
        $check = $pdo->prepare(
            'SELECT user_id
             FROM users
             WHERE LOWER(email) = LOWER(:email)'
        );

        $check->execute([
            'email' => $email
        ]);

        if ($check->fetch()) {

            $pdo->rollBack();

            $_SESSION['registration_errors'] = [
                'This email address is already registered.'
            ];

            $_SESSION['old_name'] = $fullName;
            $_SESSION['old_email'] = $email;

            redirect('/auth/register.php');
        }

        // Securely hash password
        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        if ($passwordHash === false) {
            throw new RuntimeException('Password hashing failed.');
        }

        // Insert new user
        // Database trigger creates the nine default categories.
        $insert = $pdo->prepare(
            'INSERT INTO users (
                full_name,
                email,
                password_hash
            )
            VALUES (
                :full_name,
                :email,
                :password_hash
            )
            RETURNING user_id'
        );

        $insert->execute([
            'full_name' => $fullName,
            'email' => $email,
            'password_hash' => $passwordHash
        ]);

        $userId = $insert->fetchColumn();

        // Verify default categories were created
        $categoryCheck = $pdo->prepare(
            'SELECT COUNT(*)
             FROM categories
             WHERE user_id = :user_id
               AND is_default = TRUE'
        );

        $categoryCheck->execute([
            'user_id' => $userId
        ]);

        $categoryCount = (int) $categoryCheck->fetchColumn();

        if ($categoryCount !== 9) {
            throw new RuntimeException(
                'Default category creation failed.'
            );
        }

        // Commit user and categories together
        $pdo->commit();

        set_flash(
            'success',
            'Registration successful! You can now log in.'
        );

        redirect('/auth/login.php');

    } catch (PDOException $e) {

        // Roll back incomplete registration
        if ($pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Registration database error: ' . $e->getMessage());

        // PostgreSQL unique constraint violation
        if ($e->getCode() === '23505') {

            $_SESSION['registration_errors'] = [
                'This email address is already registered.'
            ];

        } else {

            $_SESSION['registration_errors'] = [
                'Registration could not be completed. Please try again.'
            ];
        }

        $_SESSION['old_name'] = $fullName;
        $_SESSION['old_email'] = $email;

        redirect('/auth/register.php');

    } catch (Throwable $e) {

        // Roll back incomplete registration
        if ($pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log('Registration error: ' . $e->getMessage());

        $_SESSION['registration_errors'] = [
            'Something went wrong. Please try again.'
        ];

        $_SESSION['old_name'] = $fullName;
        $_SESSION['old_email'] = $email;

        redirect('/auth/register.php');
    }
}


// Retrieve previous validation errors
$errors = $_SESSION['registration_errors'] ?? [];

$oldName = $_SESSION['old_name'] ?? '';
$oldEmail = $_SESSION['old_email'] ?? '';

unset(
    $_SESSION['registration_errors'],
    $_SESSION['old_name'],
    $_SESSION['old_email']
);

$pageTitle = 'Create Account';

require_once __DIR__ . '/../../includes/header.php';

?>

<section class="auth-card">

    <h1>Create Your Account</h1>

    <p class="subtitle">
        Start managing your personal expenses with RupeeTrack.
    </p>

    <?php if (!empty($errors)): ?>

        <div class="alert error">

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <form method="POST" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()) ?>"
        >

        <div class="form-group">

            <label for="full_name">Full Name</label>

            <input
                type="text"
                id="full_name"
                name="full_name"
                maxlength="100"
                value="<?= e($oldName) ?>"
                placeholder="Enter your full name"
                required
            >

        </div>


        <div class="form-group">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                maxlength="255"
                value="<?= e($oldEmail) ?>"
                placeholder="example@email.com"
                required
            >

        </div>


        <div class="form-group">

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                maxlength="4096"
                placeholder="Minimum 8 characters"
                required
            >

        </div>


        <div class="form-group">

            <label for="confirm_password">Confirm Password</label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                maxlength="4096"
                placeholder="Enter password again"
                required
            >

        </div>


        <button type="submit" class="btn-primary">
            Create Account
        </button>

    </form>


    <p class="auth-link">

        Already have an account?

        <a href="<?= BASE_URL ?>/auth/login.php">
            Log in
        </a>

    </p>

</section>


<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
