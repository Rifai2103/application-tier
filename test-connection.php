<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Test Koneksi Database - PEMAIN</h2>";

// 1. Cek file
echo "<h3>1. Cek File Exists</h3>";
$files = [
    'app/config/Config.php',
    'app/config/Database.php',
];

foreach ($files as $file) {
    echo file_exists($file)
        ? "✅ $file - EXISTS<br>"
        : "❌ $file - NOT FOUND<br>";
}

// 2. Load file
echo "<h3>2. Load Config & Database</h3>";
require_once 'app/config/Config.php';
require_once 'app/config/Database.php';
echo "✅ Config & Database loaded<br>";

// 3. Test koneksi
echo "<h3>3. Test Database Connection</h3>";
$db = new Database();
$conn = $db->getConnection();

echo "✅ Connected to DB: " . Config::$DB_NAME . "<br>";

// 4. Test query pemain
$stmt = $conn->query("SELECT COUNT(*) AS total FROM pemain");
$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo "✅ Total pemain: " . $data['total'];
