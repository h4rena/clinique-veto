<?php

use app\middlewares\SecurityHeadersMiddleware;
use flight\net\Router;
use app\controllers\LivraisonController;
use app\controllers\DetailController;
use app\controllers\StatController;
use app\controllers\ZoneController;

/**
 * @var Router $router
 */

$router->group('', function (Router $router) {

    $router->get('/', function () {
        Flight::render('home');
    });

    $router->get('/home', function () {
        Flight::render('home');
    });


}, [SecurityHeadersMiddleware::class]);