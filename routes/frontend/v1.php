<?php

use Merudairy\Newsite\controllers\FrontendNavController;

$router->get('/', [FrontendNavController::class, 'index']);  
$router->get('/home', [FrontendNavController::class, 'index']);  
$router->get('/about', [FrontendNavController::class, 'about']);
$router->get('/products', [FrontendNavController::class, 'products']);
$router->get('/CSR', [FrontendNavController::class, 'CSR']);
$router->get('/contact', [FrontendNavController::class, 'contact']);
$router->get('/Careers', [FrontendNavController::class, 'Careers']);
$router->get('/Features', [FrontendNavController::class, 'Features']);
$router->get('/Birthday Nominations', [FrontendNavController::class, 'Birthday Nominations']);