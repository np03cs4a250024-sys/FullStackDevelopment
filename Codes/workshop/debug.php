<?php
require __DIR__ . '/config.php';
echo 'Host: ' . $host . '<br>DB: ' . $db . '<br>User: ' . $user . '<br>Pass set: ' . ($pass === 'your_password' ? 'NO (still your_password)' : 'yes') . '<br><br>';
try {
    new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo 'Connected';
} catch (Throwable $e) {
    echo htmlspecialchars($e->getMessage());
}