<?php
//untuk index.php sebagai driver utama hanya berisikan panggilan koneksi yang dibutuhkan, seperti autoload untuk composer, koneksi database, dan pemanggilan routes
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

require __DIR__ . '/../src/db.php';

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

$routes = require __DIR__ . '/../src/routes.php';
$routes($app);

$app->run();