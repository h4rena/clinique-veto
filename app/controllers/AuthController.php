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
            $this->setFlash('error', 'Adresse e-mail ou mot de passe incorrect.');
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

    public function deconnexion()
    {
        // Vide les données de session puis détruit la session et son cookie.
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();

        Flight::redirect('/connexion?deconnecte=1');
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

        $this->setFlash('success', 'Votre compte a été créé. Vous pouvez maintenant vous connecter.');
        Flight::redirect('/connexion');
    }

    public function motDePasseOublie()
    {
        Flight::render('auth/mot_de_passe_oublie');
    }

    public function traiterMotDePasseOublie()
    {
        $email = trim((string) Flight::request()->data->email);
        $user = $this->model->findByEmail($email);

        // Message identique que le compte existe ou non (anti-énumération).
        $this->setFlash(
            'success',
            "Si un compte existe avec cet e-mail, un lien de réinitialisation a été généré."
        );

        if ($user) {
            $token = $this->model->createPasswordReset((int) $user['id']);

            // Aucun envoi d'e-mail n'est configuré : en développement, on affiche le lien.
            // En production, ce lien devra être envoyé par e-mail et jamais affiché.
            $this->setFlashLink('/reinitialisation/' . $token);
        }

        Flight::redirect('/mot-de-passe-oublie');
    }

    public function reinitialiser(string $token)
    {
        $reset = $this->model->findPasswordReset($token);

        if ($reset === null) {
            $this->setFlash('error', 'Ce lien de réinitialisation est invalide ou a expiré.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        Flight::render('auth/reinitialisation', ['token' => $token]);
    }

    public function traiterReinitialisation()
    {
        $token = (string) Flight::request()->data->token;
        $motDePasse = (string) Flight::request()->data->mot_de_passe;
        $confirmation = (string) Flight::request()->data->confirmation;

        $reset = $this->model->findPasswordReset($token);

        if ($reset === null) {
            $this->setFlash('error', 'Ce lien de réinitialisation est invalide ou a expiré.');
            Flight::redirect('/mot-de-passe-oublie');
            return;
        }

        if (strlen($motDePasse) < 8) {
            $this->setFlash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            Flight::redirect('/reinitialisation/' . $token);
            return;
        }

        if ($motDePasse !== $confirmation) {
            $this->setFlash('error', 'Les deux mots de passe ne correspondent pas.');
            Flight::redirect('/reinitialisation/' . $token);
            return;
        }

        $this->model->updatePassword((int) $reset['user_id'], $motDePasse);
        $this->model->consumePasswordReset((int) $reset['id']);

        $this->setFlash('success', 'Votre mot de passe a été modifié. Vous pouvez vous connecter.');
        Flight::redirect('/connexion');
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    private function setFlashLink(string $link): void
    {
        if (isset($_SESSION['flash'])) {
            $_SESSION['flash']['link'] = $link;
        }
    }
}
