<?php
// meal_api.php - proxy endpoint to fetch healthy-ish meal ideas from an external API
// Uses TheMealDB public API: https://www.themealdb.com/

require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

header('Content-Type: application/json');

$results = [];

// Fetch a few random meals to give the user multiple options
for ($i = 0; $i < 3; $i++) {
    $remote = @file_get_contents('https://www.themealdb.com/api/json/v1/1/random.php');
    if ($remote === false) {
        continue;
    }

    $data = json_decode($remote, true);
    if (empty($data['meals'][0])) {
        continue;
    }

    $meal = $data['meals'][0];

    // Build a flat ingredient list
    $ingredients = [];
    for ($n = 1; $n <= 20; $n++) {
        $ingredient = isset($meal['strIngredient' . $n]) ? trim($meal['strIngredient' . $n]) : '';
        $measure = isset($meal['strMeasure' . $n]) ? trim($meal['strMeasure' . $n]) : '';
        if ($ingredient !== '') {
            $ingredients[] = trim($ingredient . ' ' . $measure);
        }
    }

    $results[] = [
        'title' => $meal['strMeal'],
        'description' => $meal['strInstructions'],
        'ingredients' => implode(', ', $ingredients),
    ];
}

if (!$results) {
    echo json_encode(['meals' => []]);
    exit;
}

echo json_encode(['meals' => $results]);
