<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'app/config/Config.php';
require_once 'app/config/Database.php';
require_once 'app/core/Model.php';
require_once 'app/models/Pemain.php';

$db = (new Database())->getConnection();
$pemain = new Pemain($db);

$stmt = $pemain->getAll();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Test Model Pemain</h2>";
echo "<pre>";
print_r($data);
echo "</pre>";
