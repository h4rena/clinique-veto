<?php
namespace app\controllers;

use Flight;

class HelloController
{
    public function index()
    {
        Flight::render('hello');
    }
}