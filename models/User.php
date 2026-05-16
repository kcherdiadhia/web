<?php

require_once ROOT_PATH . '/models/Model.php';

class User extends Model
{
    protected string $table      = 'users';
    protected string $primaryKey = 'user_id';

    
    public function findByEmail(string $email): ?array
    {
        return $this->queryOne(
            "SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1",
            [':email' => strtolower(trim($email))]
        );
    }

    
    public function emailExists(string $email): bool
    {
        return (int) $this->queryScalar(
            "SELECT COUNT(*) FROM users WHERE email = :email",
            [':email' => strtolower(trim($email))]
        ) > 0;
    }

    
    public function create(array $data): ?int
    {
        $ok = $this->execute(
            "INSERT INTO users (email, password_hash, role, nom, prenom, telephone, adresse, ville, code_postal)
             VALUES (:email, :hash, :role, :nom, :prenom, :tel, :adresse, :ville, :cp)",
            [
                ':email'   => strtolower(trim($data['email'])),
                ':hash'    => password_hash($data['password'], PASSWORD_BCRYPT),
                ':role'    => strtoupper($data['role']),
                ':nom'     => ucfirst(strtolower($data['nom']   ?? '')),
                ':prenom'  => ucfirst(strtolower($data['prenom'] ?? '')),
                ':tel'     => $data['telephone']   ?? null,
                ':adresse' => $data['adresse']     ?? null,
                ':ville'   => $data['ville']        ?? null,
                ':cp'      => $data['code_postal']  ?? null,
            ]
        );
        return $ok ? $this->lastInsertId() : null;
    }

    
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }
        return null;
    }

    
    public function updateProfile(int $userId, array $data): bool
    {
        return $this->execute(
            "UPDATE users SET nom=:nom, prenom=:prenom, telephone=:tel,
             adresse=:adresse, ville=:ville, code_postal=:cp
             WHERE user_id=:id",
            [
                ':nom'     => $data['nom'],
                ':prenom'  => $data['prenom'],
                ':tel'     => $data['telephone']  ?? null,
                ':adresse' => $data['adresse']    ?? null,
                ':ville'   => $data['ville']      ?? null,
                ':cp'      => $data['code_postal'] ?? null,
                ':id'      => $userId,
            ]
        );
    }

    
    public function updatePassword(int $userId, string $newPwd): bool
    {
        return $this->execute(
            "UPDATE users SET password_hash=:hash WHERE user_id=:id",
            [':hash' => password_hash($newPwd, PASSWORD_BCRYPT), ':id' => $userId]
        );
    }

    
    public function toggleActive(int $userId): bool
    {
        return $this->execute(
            "UPDATE users SET is_active = IF(is_active=1, 0, 1) WHERE user_id=:id",
            [':id' => $userId]
        );
    }

    
    public function getPaginated(int $page = 1, int $perPage = 20, string $role = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $where  = $role ? "WHERE role = :role" : "";
        $params = $role
            ? [':role' => $role, ':limit' => $perPage, ':offset' => $offset]
            : [':limit' => $perPage, ':offset' => $offset];

        return $this->query(
            "SELECT user_id, email, role, nom, prenom, telephone, ville, is_active, date_creation
             FROM users {$where}
             ORDER BY date_creation DESC
             LIMIT :limit OFFSET :offset",
            $params
        );
    }

    
    public function getStats(): array
    {
        return $this->queryOne(
            "SELECT
                COUNT(*)                                              AS total,
                SUM(role='CLIENT')                                    AS clients,
                SUM(role='RESTAURANT')                                AS restaurants,
                SUM(role='ASSOCIATION')                               AS associations,
                SUM(is_active=1)                                      AS actifs
             FROM users"
        ) ?? [];
    }
}
