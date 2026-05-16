<?php

require_once ROOT_PATH . '/models/Model.php';

class Produit extends Model
{
    protected string $table      = 'produits';
    protected string $primaryKey = 'produit_id';

    public function getByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT * FROM produits
             WHERE restaurant_id = :rid
             ORDER BY date_expiration ASC, date_ajout DESC",
            [':rid' => $restaurantId]
        );
    }

    public function getDisponiblesByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT * FROM produits
             WHERE restaurant_id = :rid AND is_disponible = 1 AND quantite_stock > 0
             ORDER BY date_expiration ASC",
            [':rid' => $restaurantId]
        );
    }

    public function create(int $restaurantId, array $data): ?int
    {
        $ok = $this->execute(
            "INSERT INTO produits (restaurant_id, nom, description, categorie,
              prix_normal, quantite_stock, date_expiration)
             VALUES (:rid, :nom, :desc, :cat, :prix, :stock, :exp)",
            [
                ':rid'   => $restaurantId,
                ':nom'   => $data['nom'],
                ':desc'  => $data['description']   ?? null,
                ':cat'   => $data['categorie']     ?? null,
                ':prix'  => (float)$data['prix_normal'],
                ':stock' => (int)$data['quantite_stock'],
                ':exp'   => !empty($data['date_expiration']) ? $data['date_expiration'] : null,
            ]
        );
        return $ok ? $this->lastInsertId() : null;
    }

    public function updateStock(int $produitId, int $qte): bool
    {
        return $this->execute(
            "UPDATE produits SET quantite_stock=:s WHERE produit_id=:id",
            [':s' => $qte, ':id' => $produitId]
        );
    }

    public function desactiver(int $produitId, int $restaurantId): bool
    {
        return $this->execute(
            "UPDATE produits SET is_disponible=0
             WHERE produit_id=:id AND restaurant_id=:rid",
            [':id' => $produitId, ':rid' => $restaurantId]
        );
    }

    public function getExpirantBientot(int $restaurantId): array
    {
        return $this->query(
            "SELECT *,
              TIMESTAMPDIFF(HOUR, NOW(), date_expiration) AS heures_restantes
             FROM produits
             WHERE restaurant_id=:rid AND is_disponible=1
               AND date_expiration BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 48 HOUR)
             ORDER BY date_expiration ASC",
            [':rid' => $restaurantId]
        );
    }
}

class Restaurant extends Model
{
    protected string $table      = 'restaurants';
    protected string $primaryKey = 'restaurant_id';

    public function findByUserId(int $userId): ?array
    {
        return $this->queryOne(
            "SELECT * FROM restaurants WHERE user_id=:uid LIMIT 1",
            [':uid' => $userId]
        );
    }

    public function create(int $userId, array $data): ?int
    {
        $ok = $this->execute(
            "INSERT INTO restaurants (user_id, nom_commercial, type_cuisine, description, siret)
             VALUES (:uid, :nom, :type, :desc, :siret)",
            [
                ':uid'   => $userId,
                ':nom'   => $data['nom_commercial'] ?? 'Mon Restaurant',
                ':type'  => $data['type_cuisine']   ?? null,
                ':desc'  => $data['description']    ?? null,
                ':siret' => $data['siret']          ?? null,
            ]
        );
        return $ok ? $this->lastInsertId() : null;
    }

    public function getStats(int $restaurantId): array
    {
        return $this->queryOne(
            "SELECT
                COUNT(DISTINCT o.offre_id)         AS nb_offres,
                COUNT(DISTINCT rv.reservation_id)  AS nb_reservations,
                COUNT(DISTINCT d.don_id)           AS nb_dons,
                COALESCE(SUM(rv.prix_total), 0)    AS chiffre_affaire
             FROM restaurants r
             LEFT JOIN offres       o  ON o.restaurant_id  = r.restaurant_id
             LEFT JOIN reservations rv ON rv.offre_id      = o.offre_id
             LEFT JOIN dons         d  ON d.restaurant_id  = r.restaurant_id
             WHERE r.restaurant_id = :rid",
            [':rid' => $restaurantId]
        ) ?? [];
    }

    public function getAll(): array
    {
        return $this->query(
            "SELECT r.*, u.email, u.ville
             FROM restaurants r JOIN users u ON u.user_id = r.user_id
             ORDER BY r.nom_commercial"
        );
    }
}

class Association extends Model
{
    protected string $table      = 'associations';
    protected string $primaryKey = 'association_id';

    public function findByUserId(int $userId): ?array
    {
        return $this->queryOne(
            "SELECT * FROM associations WHERE user_id=:uid LIMIT 1",
            [':uid' => $userId]
        );
    }

    public function create(int $userId, array $data): ?int
    {
        $ok = $this->execute(
            "INSERT INTO associations (user_id, nom_association, secteur, numero_agrement)
             VALUES (:uid, :nom, :secteur, :agrement)",
            [
                ':uid'     => $userId,
                ':nom'     => $data['nom_association'] ?? $data['nom'] ?? 'Mon Association',
                ':secteur' => $data['secteur']         ?? null,
                ':agrement'=> $data['numero_agrement'] ?? null,
            ]
        );
        return $ok ? $this->lastInsertId() : null;
    }

    public function getAllVerifiees(): array
    {
        return $this->query(
            "SELECT a.*, u.telephone
             FROM associations a JOIN users u ON u.user_id = a.user_id
             WHERE a.is_verified = 1
             ORDER BY a.nom_association"
        );
    }
}
