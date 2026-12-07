<?php
namespace app\models;

use Flight;
use flight\database\PdoWrapper;
use PDO;

class AuthModel {

    private PdoWrapper $db;

    public function __construct() {
        $this->db = Flight::db();
    }
  
    public function findByEmail(string $email) {
    $sql = "SELECT * FROM user WHERE email = :email";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':email' => $email ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);

}


    public function createUser(string $nom,string $email,string $motDePasse,int $roleId ) {
    $sql = "INSERT INTO (role_id ,nom,email,mot_de_passe) VALUES (:roleId,:nom,:email,:motDePasse)";
    $stmt = $this->db->prepare($sql);
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
    return $stmt->execute([
        ':role_id' => $roleId,
        ':nom' => $nom,
        ':email' => $email,
        ':mot_de_passe' => $hash
    ]);
    }
}