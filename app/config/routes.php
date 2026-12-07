<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;
use app\controllers\HelloController;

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


}, [SecurityHeadersMiddleware::class]);