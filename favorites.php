<?php
// favorites.php - combined view of a user's saved quotes and meals
require_once __DIR__ . '/config.php';

// Protect favorites so only logged-in users can access their data
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

$favQuotes = [];
$meals = [];

// Fetch all favorite quotes for the current user
try {
    $stmt = $pdo->prepare('SELECT q.text, q.author, f.created_at FROM favorite_quotes f JOIN quotes q ON q.id = f.quote_id WHERE f.user_id = :uid ORDER BY f.created_at DESC');
    $stmt->execute(['uid' => $userId]);
    $favQuotes = $stmt->fetchAll();
} catch (Throwable $e) {
}

try {
    $stmt = $pdo->prepare('SELECT title, description, ingredients, created_at FROM meals WHERE user_id = :uid ORDER BY created_at DESC');
    $stmt->execute(['uid' => $userId]);
    $meals = $stmt->fetchAll();
} catch (Throwable $e) {
}

// Shared layout header
include __DIR__ . '/partials/header.php';
?>
<section class="page-section">
    <header>
        <h1 class="page-title">Favorites</h1>
        <p class="page-subtitle">Your personal highlight reel &mdash; quotes and meals that keep you locked in.</p>
    </header>

    <div class="card-grid">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Quotes</div>
                    <h2 class="card-title">Saved Motivation</h2>
                </div>
            </div>
            <div class="card-body">
                <?php if ($favQuotes): ?>
                    <div class="quote-favorites-list">
                        <?php foreach ($favQuotes as $fav): ?>
                            <div>
                                <div>&ldquo;<?php echo htmlspecialchars($fav['text']); ?>&rdquo;</div>
                                <div class="helper-text">
                                    <?php if (!empty($fav['author'])): ?>
                                        &mdash; <?php echo htmlspecialchars($fav['author']); ?>
                                    <?php else: ?>
                                        &mdash; Unknown
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="muted">No favorite quotes yet. Save a few from the Quotes page and they will appear here.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-kicker">Meals</div>
                    <h2 class="card-title">Saved Meals</h2>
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
                    <p class="muted">You have not saved any meals yet. Use the Meal Generator to create and store ideas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
