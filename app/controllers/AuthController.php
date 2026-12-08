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

     public function traiterConnexion()
    {
        $email = Flight::request()->data->email;
        $motDePasse = Flight::request()->data->mot_de_passe;

        $user = $this->model->findByEmail($email);

        if (!$user || !password_verify($motDePasse, $user['mot_de_passe'])) {
            Flight::redirect('/connexion');
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role_id' => $user['role_id']
        ];

        Flight::redirect('/home');

    }

    public function traiterInscription()
    {
        $nom = Flight::request()->data->nom;
        $email = Flight::request()->data->email;
        $motDePasse = Flight::request()->data->mot_de_passe;
        $confirmation = Flight::request()->data->confirmation;

        if (empty($nom) || empty($email) || empty($motDePasse)) {
            Flight::redirect('/inscription');
            return;
        }

        if ($motDePasse !== $confirmation) {
            Flight::redirect('/inscription');
            return;
        }

        if ($this->model->findByEmail($email)) {
            Flight::redirect('/inscription');
            return;
        }

        $this->model->createUser($nom, $email, $motDePasse);

        Flight::redirect('/connexion');

    }
}