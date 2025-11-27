<?php
// login.php - username + password sign-in for Personal Gym Motivator users
require_once __DIR__ . '/config.php';

// If user is already logged in, send them to the main dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$username = '';

// When the form is submitted, validate credentials and log the user in
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Username and password are required.';
    } else {
        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE name = :name LIMIT 1');
            $stmt->execute(['name' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: index.php');
                exit;
            } else {
                $errors[] = 'Invalid username or password.';
            }
        } catch (Throwable $e) {
            $errors[] = 'Could not log you in. Please make sure the database is available.';
        }
    }
}

// Shared layout header
include __DIR__ . '/partials/header.php';
?>
<section class="page-section" style="max-width:480px; margin:0 auto;">
    <header>
        <h1 class="page-title">Sign In</h1>
        <p class="page-subtitle">Use your username and password to enter Gym Motivator.</p>
    </header>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-kicker">Welcome back</div>
                <h2 class="card-title">Enter your details</h2>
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

                <div class="form-row">
                    <label for="password" class="label">Password</label>
                    <input id="password" name="password" type="password" class="input" required />
                </div>

                <button type="submit" class="btn btn-primary">Log in</button>
            </form>

            <p class="helper-text" style="margin-top:0.8rem;">No account yet? <a href="register.php" style="color:var(--accent-soft); text-decoration:none;">Create one</a>.</p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
