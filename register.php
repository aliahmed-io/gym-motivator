<?php
// register.php - create account page for new Personal Gym Motivator users (username + password)
require_once __DIR__ . '/config.php';

// If user is already logged in, do not show registration again
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

// Handle registration form submission and create a new user account
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username and password are required.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        try {
            // Check if username is already taken
            $stmt = $pdo->prepare('SELECT id FROM users WHERE name = :name LIMIT 1');
            $stmt->execute(['name' => $username]);
            if ($stmt->fetch()) {
                $errors[] = 'This username is already taken.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                // Auto-generate an email to satisfy the NOT NULL/UNIQUE constraint
                $email = strtolower(preg_replace('/[^a-zA-Z0-9_]+/', '', $username)) . '@local.test';

                $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
                $stmt->execute([
                    'name' => $username,
                    'email' => $email,
                    'password_hash' => $hash,
                ]);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                $_SESSION['user_name'] = $username;
                header('Location: index.php');
                exit;
            }
        } catch (Throwable $e) {
            $errors[] = 'Could not create your account. Please try again.';
        }
    }
}

// Shared layout header
include __DIR__ . '/partials/header.php';
?>
<section class="page-section" style="max-width:520px; margin:0 auto;">
    <header>
        <h1 class="page-title">Create Account</h1>
        <p class="page-subtitle">Lock in your commitment. Your data stays on your machine (XAMPP).</p>
    </header>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-kicker">Join</div>
                <h2 class="card-title">Personal Gym Motivator</h2>
            </div>
        </div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $err): ?>
                        <div><?php echo htmlspecialchars($err); ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="section-stack">
                <div class="form-row">
                    <label for="username" class="label">Username</label>
                    <input id="username" name="username" type="text" class="input" value="<?php echo htmlspecialchars($username); ?>" required />
                </div>

                <div class="form-grid-two">
                    <div class="form-row">
                        <label for="password" class="label">Password</label>
                        <input id="password" name="password" type="password" class="input" required />
                    </div>
                    <div class="form-row">
                        <label for="confirm_password" class="label">Confirm</label>
                        <input id="confirm_password" name="confirm_password" type="password" class="input" required />
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Sign up</button>
            </form>

            <p class="helper-text" style="margin-top:0.8rem;">Already have an account? <a href="login.php" style="color:var(--accent-soft); text-decoration:none;">Log in</a>.</p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
