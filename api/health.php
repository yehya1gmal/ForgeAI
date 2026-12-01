<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

respond([
    'status' => 'ok',
    'service' => 'ForgeAI Studio PHP API',
    'phpVersion' => PHP_VERSION,
    'timestamp' => gmdate(DATE_ATOM),
]);
