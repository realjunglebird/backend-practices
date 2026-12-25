<?php
declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Infrastructure\Session\DbSessionHandler;
use App\Presentation\Container;
use App\Presentation\Kernel;

$container = new Container(__DIR__);

$handler = new DbSessionHandler($container->db());
session_set_save_handler($handler, true);
session_start();

return new Kernel($container);
