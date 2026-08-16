<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/../config/constants.php';

require_once __DIR__ . '/../Core/helpers.php';

$router = require __DIR__ . '/../routes/web.php';

require __DIR__ . '/../routes/admin.php';

$router->dispatch(
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD']
);
