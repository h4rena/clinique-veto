<?php
namespace app\controllers;

use Flight;
use app\models\ExempleModel;

class ExempleController {

    private ExempleModel $model;

    public function __construct() {
        $this->model = new ExempleModel();
    }

}