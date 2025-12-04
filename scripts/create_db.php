<?php
$server = 'localhost';
$database = 'master';
$targetDb = 'website';
$user = 'sa';
$pass = '1q2w3e4r';

try {
    $dsn = "sqlsrv:Server=$server;Database=$database";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    $sql = "IF DB_ID(?) IS NULL BEGIN DECLARE @sql nvarchar(max) = 'CREATE DATABASE [' + ? + ']'; EXEC(@sql); END";
    $stmt = $pdo->prepare($sql);
    // For both placeholders
    $stmt->execute([$targetDb, $targetDb]);
    echo "Database checked/created: $targetDb\n";
} catch (Throwable $e) {
    fwrite(STDERR, '[create_db] ' . $e->getMessage() . "\n");
    exit(1);
}

