<?php

$config = require __DIR__ . '/config.php';

$dbFile = $config['db_file'];

$pdo = new PDO("sqlite:" . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

return $pdo;
