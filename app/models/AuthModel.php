<?php
namespace app\models;

use Exception;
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
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser(string $nom, string $email, string $motDePasse) {
        $sqlRole = "SELECT id FROM role WHERE libelle = :libelle";

        $stmtRole = $this->db->prepare($sqlRole);
        $stmtRole->execute([':libelle' => 'utilisateur']);

        $role = $stmtRole->fetch(PDO::FETCH_ASSOC);

        if (!$role) {
            throw new Exception("Le rôle utilisateur n'existe pas.");
        }

        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $sql = "INSERT INTO user(role_id, nom, email, mot_de_passe) VALUES (:role_id, :nom, :email, :mot_de_passe)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':role_id' => $role['id'],
            ':nom' => $nom,
            ':email' => $email,
            ':mot_de_passe' => $hash
        ]);
    }

    public function updatePassword(int $userId, string $motDePasse): bool {
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $sql = "UPDATE user SET mot_de_passe = :mot_de_passe WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':mot_de_passe' => $hash,
            ':id' => $userId,
        ]);
    }

    /**
     * Crée un jeton de réinitialisation et renvoie sa valeur en clair.
     * Seul le hash du jeton est stocké en base.
     */
    public function createPasswordReset(int $userId): string {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $now = gmdate('Y-m-d H:i:s');
        $expiresAt = gmdate('Y-m-d H:i:s', time() + 3600);

        // Un seul jeton actif à la fois par utilisateur.
        $stmt = $this->db->prepare(
            "UPDATE password_reset SET used_at = :now WHERE user_id = :user_id AND used_at IS NULL"
        );
        $stmt->execute([
            ':now' => $now,
            ':user_id' => $userId,
        ]);

        $stmt = $this->db->prepare(
            "INSERT INTO password_reset (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, :expires_at)"
        );
        $stmt->execute([
            ':user_id' => $userId,
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt,
        ]);

        return $token;
    }

    /**
     * Renvoie le jeton valide (non utilisé et non expiré), ou null.
     */
    public function findPasswordReset(string $token): ?array {
        $stmt = $this->db->prepare(
            "SELECT * FROM password_reset
             WHERE token_hash = :token_hash
               AND used_at IS NULL
               AND expires_at > :now"
        );
        $stmt->execute([
            ':token_hash' => hash('sha256', $token),
            ':now' => gmdate('Y-m-d H:i:s'),
        ]);

        $reset = $stmt->fetch(PDO::FETCH_ASSOC);

        return $reset === false ? null : $reset;
    }

    public function consumePasswordReset(int $resetId): bool {
        $stmt = $this->db->prepare(
            "UPDATE password_reset SET used_at = :now WHERE id = :id"
        );

        return $stmt->execute([
            ':now' => gmdate('Y-m-d H:i:s'),
            ':id' => $resetId,
        ]);
    }
}
