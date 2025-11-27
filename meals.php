<?php
// meals.php - meal generator page where users create and save diet-friendly meals
require_once __DIR__ . '/config.php';

// Only logged-in users can generate and store meals
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submission to persist a generated meal idea
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_meal'])) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');

    if ($title === '' || $description === '') {
        $error = 'Title and description are required.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO meals (user_id, title, description, ingredients) VALUES (:uid, :title, :description, :ingredients)');
            $stmt->execute([
                'uid' => $userId,
                'title' => $title,
                'description' => $description,
                'ingredients' => $ingredients,
            ]);
            $success = 'Meal saved.';
        } catch (Throwable $e) {
            $error = 'Could not save meal.';
        }
    }
}

$meals = [];
// Load the most recent meals saved by this user
try {
    $stmt = $pdo->prepare('SELECT title, description, ingredients, created_at FROM meals WHERE user_id = :uid ORDER BY created_at DESC LIMIT 10');
    $stmt->execute(['uid' => $userId]);
    $meals = $stmt->fetchAll();
} catch (Throwable $e) {
}

// Shared site header and navigation
include __DIR__ . '/partials/header.php';
?>
<section class="page-section">
    <header>
        <h1 class="page-title">Meal Generator</h1>
        <p class="page-subtitle">Pick your building blocks and let the app turn them into a clean, gym-friendly meal idea.</p>
    </header>

    <div class="meal-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Select</div>
                    <h2 class="card-title">Ingredients & Focus</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form id="meal-form">
                    <p class="helper-text">Check everything that fits what you have and what you need right now.</p>
                    <div class="ingredient-list">
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="Lean protein + leafy greens" />
                            <span>Lean protein + leafy greens</span>
                        </label>
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="Complex carbs (rice, oats, potatoes)" />
                            <span>Complex carbs (rice, oats, potatoes)</span>
                        </label>
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="Healthy fats (avocado, olive oil, nuts)" />
                            <span>Healthy fats (avocado, olive oil, nuts)</span>
                        </label>
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="High-volume veggies" />
                            <span>High-volume veggies</span>
                        </label>
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="Hydration & low-cal drinks" />
                            <span>Hydration &amp; low-cal drinks</span>
                        </label>
                        <label class="ingredient-item">
                            <input type="checkbox" name="ingredients[]" value="Post-workout recovery focus" />
                            <span>Post-workout recovery focus</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" style="margin-top:0.9rem;">Generate meal idea</button>
                </form>

                <div id="save-meal-section" style="margin-top:1.2rem; display:none;">
                    <div class="meal-output-title" id="meal-title"></div>
                    <p class="meal-output-body" id="meal-description"></p>

                    <form method="post" style="margin-top:0.7rem;">
                        <input type="hidden" name="title" id="meal-title-input" />
                        <input type="hidden" name="description" id="meal-description-input" />
                        <input type="hidden" name="ingredients" id="meal-ingredients-input" />
                        <button type="submit" name="save_meal" class="btn btn-outline">Save meal</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Saved</div>
                    <h2 class="card-title">Your Meals</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($meals): ?>
                    <div class="section-stack">
                        <?php foreach ($meals as $meal): ?>
                            <div>
                                <div class="meal-output-title"><?php echo htmlspecialchars($meal['title']); ?></div>
                                <div class="helper-text">Ingredients: <?php echo htmlspecialchars($meal['ingredients']); ?></div>
                                <p class="meal-output-body" style="margin-top:0.25rem;">
                                    <?php echo nl2br(htmlspecialchars($meal['description'])); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="muted">You have not saved any meals yet. Generate an idea and save it to build your own meal library.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
