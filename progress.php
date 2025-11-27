<?php
// progress.php - log body, strength, and habit stats and visualize trends with charts
require_once __DIR__ . '/config.php';

// Only logged-in users can view and update their progress
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$bodyMsg = '';
$strengthMsg = '';
$habitMsg = '';
$bodyErr = '';
$strengthErr = '';
$habitErr = '';

// Handle form submissions for body, strength, and daily habit logs
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_body'])) {
        $date = $_POST['entry_date'] ?? '';
        if ($date === '') {
            $date = date('Y-m-d');
        }
        $weight = $_POST['weight'] !== '' ? (float) $_POST['weight'] : null;
        $waist = $_POST['waist'] !== '' ? (float) $_POST['waist'] : null;
        $chest = $_POST['chest'] !== '' ? (float) $_POST['chest'] : null;
        $arms = $_POST['arms'] !== '' ? (float) $_POST['arms'] : null;

        // Query strength data for the multi-line strength chart
try {
            $stmt = $pdo->prepare('INSERT INTO body_progress (user_id, entry_date, weight, waist, chest, arms) VALUES (:uid, :date, :weight, :waist, :chest, :arms)');
            $stmt->execute([
                'uid' => $userId,
                'date' => $date,
                'weight' => $weight,
                'waist' => $waist,
                'chest' => $chest,
                'arms' => $arms,
            ]);
            $bodyMsg = 'Body stats logged.';
        } catch (Throwable $e) {
            $bodyErr = 'Could not save body progress.';
        }
    }

    if (isset($_POST['save_strength'])) {
        $date = $_POST['entry_date'] ?? '';
        if ($date === '') {
            $date = date('Y-m-d');
        }
        $bench = $_POST['bench'] !== '' ? (float) $_POST['bench'] : null;
        $squat = $_POST['squat'] !== '' ? (float) $_POST['squat'] : null;
        $deadlift = $_POST['deadlift'] !== '' ? (float) $_POST['deadlift'] : null;
        $ohp = $_POST['overhead_press'] !== '' ? (float) $_POST['overhead_press'] : null;
        $pullUps = $_POST['pull_ups'] !== '' ? (int) $_POST['pull_ups'] : null;

        try {
            $stmt = $pdo->prepare('INSERT INTO strength_progress (user_id, entry_date, bench, squat, deadlift, overhead_press, pull_ups) VALUES (:uid, :date, :bench, :squat, :deadlift, :ohp, :pullups)');
            $stmt->execute([
                'uid' => $userId,
                'date' => $date,
                'bench' => $bench,
                'squat' => $squat,
                'deadlift' => $deadlift,
                'ohp' => $ohp,
                'pullups' => $pullUps,
            ]);
            $strengthMsg = 'Strength stats logged.';
        } catch (Throwable $e) {
            $strengthErr = 'Could not save strength progress.';
        }
    }

    if (isset($_POST['save_habit'])) {
        $date = $_POST['entry_date'] ?? '';
        if ($date === '') {
            $date = date('Y-m-d');
        }
        $sleep = $_POST['sleep_hours'] !== '' ? (float) $_POST['sleep_hours'] : null;
        $steps = $_POST['steps'] !== '' ? (int) $_POST['steps'] : null;
        $water = $_POST['water_intake'] !== '' ? (float) $_POST['water_intake'] : null;
        $notes = trim($_POST['notes'] ?? '');

        try {
            $stmt = $pdo->prepare('INSERT INTO habits (user_id, entry_date, sleep_hours, steps, water_intake, notes) VALUES (:uid, :date, :sleep, :steps, :water, :notes)');
            $stmt->execute([
                'uid' => $userId,
                'date' => $date,
                'sleep' => $sleep,
                'steps' => $steps,
                'water' => $water,
                'notes' => $notes,
            ]);
            $habitMsg = 'Habits logged.';
        } catch (Throwable $e) {
            $habitErr = 'Could not save habits.';
        }
    }
}

$bodyRows = [];
$strengthRows = [];
$habitRows = [];

// Query body progress data (weight over time) for the weight chart
try {
    $stmt = $pdo->prepare('SELECT entry_date, weight FROM body_progress WHERE user_id = :uid AND weight IS NOT NULL ORDER BY entry_date ASC LIMIT 20');
    $stmt->execute(['uid' => $userId]);
    $bodyRows = $stmt->fetchAll();
} catch (Throwable $e) {
}

try {
    $stmt = $pdo->prepare('SELECT entry_date, bench, squat, deadlift FROM strength_progress WHERE user_id = :uid ORDER BY entry_date ASC LIMIT 20');
    $stmt->execute(['uid' => $userId]);
    $strengthRows = $stmt->fetchAll();
} catch (Throwable $e) {
}

$bodyLabels = [];
$bodyWeights = [];
foreach ($bodyRows as $row) {
    $bodyLabels[] = $row['entry_date'];
    $bodyWeights[] = $row['weight'] !== null ? (float) $row['weight'] : null;
}

$strengthLabels = [];
$benchData = [];
$squatData = [];
$deadliftData = [];
foreach ($strengthRows as $row) {
    $strengthLabels[] = $row['entry_date'];
    $benchData[] = $row['bench'] !== null ? (float) $row['bench'] : null;
    $squatData[] = $row['squat'] !== null ? (float) $row['squat'] : null;
    $deadliftData[] = $row['deadlift'] !== null ? (float) $row['deadlift'] : null;
}

// Query habits data to visualize sleep, steps, and water
try {
    $stmt = $pdo->prepare('SELECT entry_date, sleep_hours, steps, water_intake FROM habits WHERE user_id = :uid ORDER BY entry_date ASC LIMIT 20');
    $stmt->execute(['uid' => $userId]);
    $habitRows = $stmt->fetchAll();
} catch (Throwable $e) {
}

$habitLabels = [];
$sleepData = [];
$stepsData = [];
$waterData = [];
foreach ($habitRows as $row) {
    $habitLabels[] = $row['entry_date'];
    $sleepData[] = $row['sleep_hours'] !== null ? (float) $row['sleep_hours'] : null;
    $stepsData[] = $row['steps'] !== null ? (int) $row['steps'] : null;
    $waterData[] = $row['water_intake'] !== null ? (float) $row['water_intake'] : null;
}

// Shared layout header and navigation
include __DIR__ . '/partials/header.php';
?>
<section class="page-section">
    <header>
        <h1 class="page-title">Progress Tracker</h1>
        <p class="page-subtitle">Log your numbers. Watch the red lines trend upward. Momentum you can see.</p>
    </header>

    <div class="progress-grid" style="margin-bottom:1.4rem;">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Body</div>
                    <h2 class="card-title">Body Progress</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($bodyMsg): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($bodyMsg); ?></div>
                <?php endif; ?>
                <?php if ($bodyErr): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($bodyErr); ?></div>
                <?php endif; ?>

                <form method="post" class="section-stack">
                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="body_date">Date</label>
                            <input id="body_date" class="input" type="date" name="entry_date" value="<?php echo htmlspecialchars(date('Y-m-d')); ?>" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="weight">Weight (kg)</label>
                            <input id="weight" class="input" type="number" step="0.1" name="weight" />
                        </div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="waist">Waist (cm)</label>
                            <input id="waist" class="input" type="number" step="0.1" name="waist" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="chest">Chest (cm)</label>
                            <input id="chest" class="input" type="number" step="0.1" name="chest" />
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="label" for="arms">Arms (cm)</label>
                        <input id="arms" class="input" type="number" step="0.1" name="arms" />
                    </div>

                    <button class="btn btn-primary" type="submit" name="save_body">Save body log</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Strength</div>
                    <h2 class="card-title">Lifts & Reps</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($strengthMsg): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($strengthMsg); ?></div>
                <?php endif; ?>
                <?php if ($strengthErr): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($strengthErr); ?></div>
                <?php endif; ?>

                <form method="post" class="section-stack">
                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="strength_date">Date</label>
                            <input id="strength_date" class="input" type="date" name="entry_date" value="<?php echo htmlspecialchars(date('Y-m-d')); ?>" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="bench">Bench (kg)</label>
                            <input id="bench" class="input" type="number" step="0.5" name="bench" />
                        </div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="squat">Squat (kg)</label>
                            <input id="squat" class="input" type="number" step="0.5" name="squat" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="deadlift">Deadlift (kg)</label>
                            <input id="deadlift" class="input" type="number" step="0.5" name="deadlift" />
                        </div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="overhead_press">OHP (kg)</label>
                            <input id="overhead_press" class="input" type="number" step="0.5" name="overhead_press" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="pull_ups">Pull-ups (reps)</label>
                            <input id="pull_ups" class="input" type="number" step="1" name="pull_ups" />
                        </div>
                    </div>

                    <button class="btn btn-primary" type="submit" name="save_strength">Save strength log</button>
                </form>
            </div>
        </div>
    </div>

    <div class="progress-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Habits</div>
                    <h2 class="card-title">Daily Habits</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($habitMsg): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($habitMsg); ?></div>
                <?php endif; ?>
                <?php if ($habitErr): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($habitErr); ?></div>
                <?php endif; ?>

                <form method="post" class="section-stack">
                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="habit_date">Date</label>
                            <input id="habit_date" class="input" type="date" name="entry_date" value="<?php echo htmlspecialchars(date('Y-m-d')); ?>" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="sleep_hours">Sleep (hours)</label>
                            <input id="sleep_hours" class="input" type="number" step="0.1" name="sleep_hours" />
                        </div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label class="label" for="steps">Steps</label>
                            <input id="steps" class="input" type="number" step="100" name="steps" />
                        </div>
                        <div class="form-row">
                            <label class="label" for="water_intake">Water (L)</label>
                            <input id="water_intake" class="input" type="number" step="0.1" name="water_intake" />
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="label" for="notes">Notes</label>
                        <textarea id="notes" class="textarea" name="notes" placeholder="Energy, focus, cravings, anything worth noting..."></textarea>
                    </div>

                    <button class="btn btn-primary" type="submit" name="save_habit">Save habit log</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Charts</div>
                    <h2 class="card-title">Visual Progress</h2>
                </div>
            </div>
            <div class="card-body">
                <div class="charts-grid">
                    <div class="chart-card">
                        <canvas id="weightChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <canvas id="strengthChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <canvas id="habitsChart"></canvas>
                    </div>
                </div>
                <p class="helper-text" style="margin-top:0.7rem;">Charts use your last few logs &mdash; keep entering data to see cleaner trends.</p>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
  var weightLabels = <?php echo json_encode($bodyLabels); ?>;
  var weightData = <?php echo json_encode($bodyWeights); ?>;
  var strengthLabels = <?php echo json_encode($strengthLabels); ?>;
  var benchData = <?php echo json_encode($benchData); ?>;
  var squatData = <?php echo json_encode($squatData); ?>;
  var deadliftData = <?php echo json_encode($deadliftData); ?>;
  var habitLabels = <?php echo json_encode($habitLabels); ?>;
  var sleepData = <?php echo json_encode($sleepData); ?>;
  var stepsData = <?php echo json_encode($stepsData); ?>;
  var waterData = <?php echo json_encode($waterData); ?>;

  if (weightLabels.length && document.getElementById('weightChart')) {
    var ctxW = document.getElementById('weightChart').getContext('2d');
    new Chart(ctxW, {
      type: 'line',
      data: {
        labels: weightLabels,
        datasets: [
          {
            label: 'Weight (kg)',
            data: weightData,
            borderColor: '#e50914',
            backgroundColor: 'rgba(229,9,20,0.25)',
            borderWidth: 2,
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: '#ff4b5c'
          }
        ]
      },
      options: {
        plugins: {
          legend: {
            labels: { color: '#f5f5f5', font: { size: 11 } }
          }
        },
        scales: {
          x: {
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.06)' }
          },
          y: {
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.05)' }
          }
        }
      }
    });
  }

  if (strengthLabels.length && document.getElementById('strengthChart')) {
    var ctxS = document.getElementById('strengthChart').getContext('2d');
    new Chart(ctxS, {
      type: 'line',
      data: {
        labels: strengthLabels,
        datasets: [
          {
            label: 'Bench',
            data: benchData,
            borderColor: '#e50914',
            backgroundColor: 'rgba(229,9,20,0.18)',
            borderWidth: 2,
            tension: 0.32,
            pointRadius: 2.5
          },
          {
            label: 'Squat',
            data: squatData,
            borderColor: '#ff9a3c',
            backgroundColor: 'rgba(255,154,60,0.18)',
            borderWidth: 2,
            tension: 0.32,
            pointRadius: 2.5
          },
          {
            label: 'Deadlift',
            data: deadliftData,
            borderColor: '#32e0c4',
            backgroundColor: 'rgba(50,224,196,0.18)',
            borderWidth: 2,
            tension: 0.32,
            pointRadius: 2.5
          }
        ]
      },
      options: {
        plugins: {
          legend: {
            labels: { color: '#f5f5f5', font: { size: 11 } }
          }
        },
        scales: {
          x: {
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.06)' }
          },
          y: {
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.05)' }
          }
        }
      }
    });
  }

  if (habitLabels.length && document.getElementById('habitsChart')) {
    var ctxH = document.getElementById('habitsChart').getContext('2d');
    new Chart(ctxH, {
      type: 'bar',
      data: {
        labels: habitLabels,
        datasets: [
          {
            label: 'Sleep (h)',
            data: sleepData,
            backgroundColor: 'rgba(229,9,20,0.4)',
            borderColor: '#e50914',
            borderWidth: 1.5,
            yAxisID: 'y',
          },
          {
            label: 'Steps',
            data: stepsData,
            backgroundColor: 'rgba(50,224,196,0.25)',
            borderColor: '#32e0c4',
            borderWidth: 1.5,
            type: 'line',
            yAxisID: 'y1',
            tension: 0.3,
            pointRadius: 2.5,
          },
          {
            label: 'Water (L)',
            data: waterData,
            backgroundColor: 'rgba(255,154,60,0.3)',
            borderColor: '#ff9a3c',
            borderWidth: 1.5,
            yAxisID: 'y',
          }
        ]
      },
      options: {
        plugins: {
          legend: {
            labels: { color: '#f5f5f5', font: { size: 11 } }
          }
        },
        scales: {
          x: {
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.06)' }
          },
          y: {
            position: 'left',
            title: { display: true, text: 'Sleep & Water', color: '#a0a0b5' },
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { color: 'rgba(255,255,255,0.05)' }
          },
          y1: {
            position: 'right',
            title: { display: true, text: 'Steps', color: '#a0a0b5' },
            ticks: { color: '#a0a0b5', font: { size: 10 } },
            grid: { drawOnChartArea: false }
          }
        }
      }
    });
  }
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
