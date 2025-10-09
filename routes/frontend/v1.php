<?php

use Merudairy\Newsite\controllers\FrontendNavController;

$router->get('/', [FrontendNavController::class, 'index']);  
$router->get('/home', [FrontendNavController::class, 'index']);  
$router->get('/about', [FrontendNavController::class, 'about']);  