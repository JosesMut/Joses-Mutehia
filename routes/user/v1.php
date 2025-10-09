<?php

use Merudairy\Newsite\controllers\Auth\UserController;

$router->get('/users', [UserController::class, 'index']);
$router->group('/api/v1', function ($router) {
    $router->post('/users', [UserController::class, 'create']);
    $router->put('/users/{id}', [UserController::class, 'edit']);
    $router->get('/users/all', [UserController::class, 'all']);
    $router->delete('/users/{id}', [UserController::class, 'delete']);
    // auth login
    $router->post('/auth/login', [UserController::class, 'login']);
});
// routes/user/v1.php      // shows the form (optional, you may already have this)
$router->post('/user/login', 'Auth\\UserController@login');     // handles the AJAX POST
