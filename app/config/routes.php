<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;
use app\controllers\HelloController;
use app\controllers\AuthController;

/**
 * @var Router $router
 */

$router->group('', function (Router $router) {

    $router->get('/', function () {
        Flight::render('hello');
    });

    $router->get('/home', function () {
        Flight::render('hello');
    });

    $router->get('/connexion', [new AuthController(), 'connexion']);
    $router->post('/connexion', [new AuthController(), 'traiterConnexion']);
    $router->get('/inscription', [new AuthController(), 'inscription']);
    $router->post('/inscription', [new AuthController(), 'traiterInscription']);

    
}, [SecurityHeadersMiddleware::class]);