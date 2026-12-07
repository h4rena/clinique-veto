<?php
namespace app\models;

use Flight;
use flight\database\PdoWrapper;

class ExempleModel {

    private PdoWrapper $db;

    public function __construct() {
        $this->db = Flight::db();
    }

	}