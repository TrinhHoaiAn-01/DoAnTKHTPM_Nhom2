<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

use App\Core\Application;

$app = new Application();

require ROOT_PATH . '/routes/web.php';
require ROOT_PATH . '/routes/api.php';

$app->run();
