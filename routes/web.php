<?php

use App\Controllers\Web\TodoController;
use App\Controllers\Web\NewController;

$router->add('GET', '/', TodoController::class, 'index');
$router->add('GET', '/new', NewController::class, 'index');

return $router;