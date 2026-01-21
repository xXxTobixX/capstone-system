<?php
require_once 'config/database.php';
$pdo = getConnection();
$stmt = $pdo->query('SHOW TABLES');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo "Database tables:\n";
foreach($tables as $table) {
    echo "- $table\n";
}
?>