<?php
declare(strict_types=1);

require __DIR__ . '/helpers.php';
require __DIR__ . '/Db.php';
require __DIR__ . '/OrderRepository.php';

$config = loadConfig(__DIR__ . '/../.env');
$db = Db::connect($config);
