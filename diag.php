<?php
// Temporary diagnostic — delete after use
header('Content-Type: text/plain');
echo "=== SERVER DIAGNOSTIC ===\n\n";
echo "PHP version: " . PHP_VERSION . "\n";
echo "Document root: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'unknown') . "\n";
echo "Script path: " . __FILE__ . "\n";
echo "Script dir:  " . __DIR__ . "\n\n";

echo "=== GIT ===\n";
$gitLog = shell_exec('cd ' . escapeshellarg(__DIR__) . ' && git log --oneline -5 2>&1');
echo $gitLog ? $gitLog : "(git not available or not a repo)\n";

echo "\n=== KEY FILES (last modified) ===\n";
$files = [
    'admin/settings.php',
    'admin/reviews.php',
    'admin/orders.php',
    'includes/functions.php',
    'index.php',
    'pages/forgot_password.php',
];
foreach ($files as $f) {
    $path = __DIR__ . '/' . $f;
    echo $f . ': ' . (file_exists($path) ? date('Y-m-d H:i:s', filemtime($path)) : 'MISSING') . "\n";
}

echo "\n=== SETTINGS TABLE ===\n";
$env = __DIR__ . '/.env';
if (file_exists($env)) {
    $lines = file($env, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, 'DB_') === 0) {
            putenv($line);
        }
    }
}
$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';
$dbName = getenv('DB_NAME') ?: 'swissbricks';
$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    echo "DB error: " . $conn->connect_error . "\n";
} else {
    $r = $conn->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('review_voucher_enabled','trustpilot_url','trustpilot_businessunit_id') ORDER BY setting_key");
    if ($r) while ($row = $r->fetch_assoc()) echo $row['setting_key'] . ' = ' . $row['setting_value'] . "\n";
    echo "\nusers columns: ";
    $cols = $conn->query("SHOW COLUMNS FROM users LIKE 'reset_%'");
    $found = [];
    while ($c = $cols->fetch_assoc()) $found[] = $c['Field'];
    echo $found ? implode(', ', $found) : 'reset_token / reset_expiry MISSING';
    echo "\n";
    $conn->close();
}
