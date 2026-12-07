<?php

namespace app\controllers;

use app\models\AuthModel;
use Flight;

class AuthController
{
    private AuthModel $model;

    public function __construct()
    {
        $this->model = new AuthModel();
    }

    public function connexion()
    {
        Flight::render('auth/connexion');
    }

    public function inscription()
    {
        Flight::render('auth/inscription');
    }
}