<?php
$pdo = new PDO('sqlsrv:Server=localhost;Database=website', 'sa', '1q2w3e4r');
$sql = "SELECT DATA_TYPE, DATETIME_PRECISION FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='news' AND COLUMN_NAME='published_at'";
foreach ($pdo->query($sql) as $r) {
    echo $r['DATA_TYPE'], ' ', ($r['DATETIME_PRECISION'] ?? ''), "\n";
}

