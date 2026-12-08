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


public function createUser(string $nom,string $email,string $motDePasse) {
    $sqlRole = "SELECT id FROM role WHERE libelle = :libelle";

    $stmtRole = $this->db->prepare($sqlRole);
    $stmtRole->execute(['libelle' => 'utilisateur']);

    $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

    if (!$role) {
        throw new Exception("Le rôle utilisateur n'existe pas.");
    }

    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user(role_id, nom, email, mot_de_passe) VALUES (:role_id, :nom, :email, :mot_de_passe)";

    $stmt = $this->db->prepare($sql);

    return $stmt->execute([
        'role_id' => $role['id'],
        'nom' => $nom,
        'email' => $email,
        'mot_de_passe' => $hash
        ]);
    }
}