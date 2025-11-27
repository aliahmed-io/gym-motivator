<?php
// quotes_random.php - small API endpoint that returns a random motivation quote as JSON
require_once __DIR__ . '/config.php';

// Tell the browser that this response is JSON
header('Content-Type: application/json');

try {
    // Pick one random quote from the quotes table
    $stmt = $pdo->query('SELECT id, text, author FROM quotes ORDER BY RAND() LIMIT 1');
    $quote = $stmt->fetch();
    if (!$quote) {
        echo json_encode(['error' => 'No quotes found']);
        exit;
    }
    echo json_encode(
        [
            'id' => (int) $quote['id'],
            'text' => $quote['text'],
            'author' => $quote['author'],
        ]
    );
} catch (Throwable $e) {
    echo json_encode(['error' => 'Failed to load quote']);
}
