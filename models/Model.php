<?php

require_once ROOT_PATH . '/config/Database.php';

abstract class Model
{
    protected PDO    $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    
    public function findAll(string $orderBy = ''): array
    {
        $sql  = "SELECT * FROM {$this->table}";
        if ($orderBy) $sql .= " ORDER BY {$orderBy}";
        return $this->db->query($sql)->fetchAll();
    }

    
    public function count(string $where = '', array $params = []): int
    {
        $sql  = "SELECT COUNT(*) FROM {$this->table}";
        if ($where) $sql .= " WHERE {$where}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    
    protected function query(string $sql, array $params = []): array
    {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('[COOLTIME SQL ERROR] ' . $e->getMessage() . ' | SQL: ' . $sql);
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                throw $e;
            }
            return [];
        }
    }

    
    protected function queryOne(string $sql, array $params = []): ?array
    {
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            $row  = $stmt->fetch();
            return $row ?: null;
        } catch (PDOException $e) {
            error_log('[COOLTIME SQL ERROR] ' . $e->getMessage() . ' | SQL: ' . $sql);
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                throw $e;
            }
            return null;
        }
    }

    
    protected function queryScalar(string $sql, array $params = []): mixed
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    
    protected function execute(string $sql, array $params = []): bool
    {
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log('[COOLTIME SQL ERROR] ' . $e->getMessage() . ' | SQL: ' . $sql);
            if (defined('DEBUG_MODE') && DEBUG_MODE) {
                throw $e; // affiche l'erreur en dev
            }
            return false;
        }
    }

    
    protected function lastInsertId(): int
    {
        return (int) $this->db->lastInsertId();
    }
}
