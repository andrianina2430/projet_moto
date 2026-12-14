<?php
// Point d'entrée unique — PHP Flight MVC
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/DBConnect.php';

$config = require __DIR__ . '/../app/config/config.php';
Flight::set('config', $config);
Flight::set('flight.views.path', __DIR__ . '/../app/views');

require __DIR__ . '/../app/config/routes.php';

Flight::start();
