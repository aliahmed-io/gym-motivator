<?php
// index.php - Weekly Workout Calendar page (plan and review workouts)
require_once __DIR__ . '/config.php';

// Redirect unauthenticated visitors to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submission to save the current week's workout plan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_workouts'])) {
    $weekStart = !empty($_POST['week_start']) ? $_POST['week_start'] : date('Y-m-d');
    $daysKeys = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    $days = [];
    foreach ($daysKeys as $key) {
        $days[$key] = trim($_POST[$key] ?? '');
    }

    try {
        $stmt = $pdo->prepare('INSERT INTO weekly_workouts (user_id, week_start, mon, tue, wed, thu, fri, sat, sun) VALUES (:user_id, :week_start, :mon, :tue, :wed, :thu, :fri, :sat, :sun)');
        $stmt->execute([
            'user_id' => $userId,
            'week_start' => $weekStart,
            'mon' => $days['mon'],
            'tue' => $days['tue'],
            'wed' => $days['wed'],
            'thu' => $days['thu'],
            'fri' => $days['fri'],
            'sat' => $days['sat'],
            'sun' => $days['sun'],
        ]);
        $success = 'Weekly plan saved.';
    } catch (Throwable $e) {
        $error = 'Could not save workouts.';
    }
}

$latestWeek = null;
// Load the most recently saved week for this user (used for snapshot display and defaults)
try {
    $stmt = $pdo->prepare('SELECT * FROM weekly_workouts WHERE user_id = :uid ORDER BY week_start DESC, id DESC LIMIT 1');
    $stmt->execute(['uid' => $userId]);
    $latestWeek = $stmt->fetch();
} catch (Throwable $e) {
}

// Shared site header and navigation
include __DIR__ . '/partials/header.php';
?>
<section class="page-section">
    <header>
        <h1 class="page-title">Weekly Workout Calendar</h1>
        <p class="page-subtitle">Plan your week, stay consistent, and let the red zone keep you accountable.</p>
    </header>

    <div class="card-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Plan</div>
                    <h2 class="card-title">This Week's Workouts</h2>
                </div>
                <span class="badge badge-pill">Mon &ndash; Sun</span>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="week-meta">
                        <div class="form-row">
                            <label class="label" for="week_start">Week starting</label>
                            <input type="date" id="week_start" name="week_start" class="input" value="<?php echo htmlspecialchars($latestWeek['week_start'] ?? date('Y-m-d')); ?>" />
                        </div>
                        <span class="chip-soft">Lock in your schedule for the week.</span>
                    </div>

                    <div class="week-grid">
                        <?php
                        $labels = ['mon' => 'Monday', 'tue' => 'Tuesday', 'wed' => 'Wednesday', 'thu' => 'Thursday', 'fri' => 'Friday', 'sat' => 'Saturday', 'sun' => 'Sunday'];
                        foreach ($labels as $key => $label):
                            $val = $latestWeek[$key] ?? '';
                            ?>
                            <div class="week-day">
                                <span class="week-label"><?php echo $label; ?></span>
                                <input type="text" name="<?php echo $key; ?>" class="week-input" placeholder="e.g. Push session, cardio, rest" value="<?php echo htmlspecialchars($val); ?>" />
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="margin-top: 1.1rem; display:flex; justify-content: space-between; gap:0.75rem; align-items:center;">
                        <p class="helper-text">Tip: mix strength, conditioning, and full rest days. Consistency beats perfection.</p>
                        <button type="submit" name="save_workouts" class="btn btn-primary">Save week</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Snapshot</div>
                    <h2 class="card-title">Last Saved Week</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($latestWeek): ?>
                    <p class="helper-text">Week of <?php echo htmlspecialchars($latestWeek['week_start']); ?></p>
                    <table style="width:100%; margin-top:0.6rem; border-collapse:collapse; font-size:0.9rem;">
                        <tbody>
                        <?php foreach ($labels as $key => $label): ?>
                            <tr>
                                <td style="padding:0.3rem 0.4rem; color:var(--muted); width:34%; text-transform:uppercase; letter-spacing:0.12em; font-size:0.78rem;">
                                    <?php echo $label; ?>
                                </td>
                                <td style="padding:0.3rem 0.4rem;">
                                    <?php echo htmlspecialchars($latestWeek[$key] ?: '---'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="muted">No weeks saved yet. Plan your first week and hit save to start your streak.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
