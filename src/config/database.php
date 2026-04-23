<?php
$db_path = getenv('DB_PATH') ?: __DIR__ . '/../data/app.db';

$data_dir = dirname($db_path);
if (!is_dir($data_dir)) {
    mkdir($data_dir, 0755, true);
}

try {
    $pdo = new PDO('sqlite:' . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Initialisation automatique de la base au premier appel
    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id       INTEGER PRIMARY KEY AUTOINCREMENT,
        email    TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL
    )');

    $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
        $stmt->execute(['admin@example.com', 'password']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    die('Erreur SQLite : ' . $e->getMessage());
}
