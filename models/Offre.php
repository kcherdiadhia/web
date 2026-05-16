<?php

require_once ROOT_PATH . '/models/Model.php';

class Offre extends Model
{
    protected string $table      = 'offres';
    protected string $primaryKey = 'offre_id';

    
    public function getActives(array $filtres = []): array
    {
        $where  = ["o.statut = 'ACTIVE'", "o.date_fin > NOW()", "o.quantite_restante > 0"];
        $params = [];

        if (!empty($filtres['ville'])) {
            $where[]         = "u.ville = :ville";
            $params[':ville'] = $filtres['ville'];
        }
        if (!empty($filtres['categorie'])) {
            $where[]            = "p.categorie = :categorie";
            $params[':categorie'] = $filtres['categorie'];
        }
        if (!empty($filtres['prix_max'])) {
            $where[]          = "o.prix_reduit <= :prix_max";
            $params[':prix_max'] = (float) $filtres['prix_max'];
        }
        if (!empty($filtres['recherche'])) {
            $where[]          = "(o.titre LIKE :rech OR r.nom_commercial LIKE :rech2)";
            $params[':rech']  = '%' . $filtres['recherche'] . '%';
            $params[':rech2'] = '%' . $filtres['recherche'] . '%';
        }

        return $this->query(
            "SELECT o.*,
                    r.nom_commercial AS restaurant_nom, r.restaurant_id,
                    u.ville, p.nom AS produit_nom, p.categorie,
                    p.date_expiration, p.image_url, p.prix_normal
             FROM offres o
             JOIN restaurants r ON r.restaurant_id = o.restaurant_id
             JOIN produits    p ON p.produit_id    = o.produit_id
             JOIN users       u ON u.user_id       = r.user_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY o.pourcentage_reduction DESC",
            $params
        );
    }

    
    public function getByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT o.*, p.nom AS produit_nom, p.prix_normal, p.quantite_stock
             FROM offres o
             JOIN produits p ON p.produit_id = o.produit_id
             WHERE o.restaurant_id = :rid
             ORDER BY o.date_creation DESC",
            [':rid' => $restaurantId]
        );
    }

    
    public function creer(int $produitId, int $restaurantId, array $data): array
    {
        $stmt = $this->db->prepare(
            "CALL sp_creer_offre(:pid, :rid, :titre, :desc, :prix, :qte, :fin, @offre_id, @message)"
        );
        $stmt->execute([
            ':pid'   => $produitId,
            ':rid'   => $restaurantId,
            ':titre' => $data['titre'],
            ':desc'  => $data['description'] ?? '',
            ':prix'  => (float) $data['prix_reduit'],
            ':qte'   => (int)   $data['quantite_limite'],
            ':fin'   => $data['date_fin'],
        ]);

        $row = $this->db->query("SELECT @offre_id AS id, @message AS message")->fetch();
        return [
            'id'      => $row['id'],
            'message' => $row['message'],
            'success' => str_starts_with($row['message'] ?? '', 'SUCCES'),
        ];
    }

    
    public function creerPHP(int $produitId, int $restaurantId, array $data): array
    {
        
        $produit = $this->queryOne(
            "SELECT prix_normal, quantite_stock, restaurant_id FROM produits
             WHERE produit_id=:id AND is_disponible=1",
            [':id' => $produitId]
        );

        if (!$produit) return ['success' => false, 'message' => 'Produit introuvable.'];
        if ($produit['restaurant_id'] != $restaurantId) return ['success' => false, 'message' => 'Ce produit ne vous appartient pas.'];

        $prixReduit = (float) $data['prix_reduit'];
        if ($prixReduit >= $produit['prix_normal']) return ['success' => false, 'message' => 'Le prix réduit doit être inférieur au prix normal.'];

        $reduction = round((($produit['prix_normal'] - $prixReduit) / $produit['prix_normal']) * 100, 2);

        $ok = $this->execute(
            "INSERT INTO offres (produit_id, restaurant_id, titre, description,
              prix_reduit, pourcentage_reduction, quantite_limite, quantite_restante, date_fin, statut)
             VALUES (:pid, :rid, :titre, :desc, :prix, :reduc, :qte, :qte2, :fin, 'ACTIVE')",
            [
                ':pid'   => $produitId,
                ':rid'   => $restaurantId,
                ':titre' => $data['titre'],
                ':desc'  => $data['description'] ?? '',
                ':prix'  => $prixReduit,
                ':reduc' => $reduction,
                ':qte'   => (int) $data['quantite_limite'],
                ':qte2'  => (int) $data['quantite_limite'],
                ':fin'   => $data['date_fin'],
            ]
        );
        if (!$ok) return ['success' => false, 'message' => "Erreur SQL lors de la création de l'offre. Vérifiez les logs WAMP."];
        $id = $this->lastInsertId();
        return ['success' => true, 'id' => $id, 'message' => "Offre créée avec {$reduction}% de réduction."];
    }

    
    public function annuler(int $offreId, int $restaurantId): bool
    {
        return $this->execute(
            "UPDATE offres SET statut='ANNULEE' WHERE offre_id=:id AND restaurant_id=:rid",
            [':id' => $offreId, ':rid' => $restaurantId]
        );
    }
}

class Reservation extends Model
{
    protected string $table      = 'reservations';
    protected string $primaryKey = 'reservation_id';

    
    public function reserver(int $offreId, int $clientId, int $quantite): array
    {
        try {
            $stmt = $this->db->prepare(
                "CALL sp_reserver(:oid, :cid, :qte, @resa_id, @message)"
            );
            $stmt->execute([':oid' => $offreId, ':cid' => $clientId, ':qte' => $quantite]);
            $row = $this->db->query("SELECT @resa_id AS id, @message AS message")->fetch();
            return [
                'id'      => $row['id'],
                'message' => $row['message'],
                'success' => str_starts_with($row['message'] ?? '', 'SUCCES'),
            ];
        } catch (PDOException $e) {
            
            return $this->reserverPHP($offreId, $clientId, $quantite);
        }
    }

    
    private function reserverPHP(int $offreId, int $clientId, int $quantite): array
    {
        $offre = $this->queryOne(
            "SELECT * FROM offres WHERE offre_id=:id FOR UPDATE",
            [':id' => $offreId]
        );
        if (!$offre || $offre['statut'] !== 'ACTIVE') return ['success' => false, 'message' => 'Offre non disponible.'];
        if ($offre['quantite_restante'] < $quantite)  return ['success' => false, 'message' => 'Stock insuffisant.'];

        $total = $offre['prix_reduit'] * $quantite;

        $this->execute(
            "INSERT INTO reservations (offre_id, client_id, quantite, prix_total, statut, date_retrait)
             VALUES (:oid, :cid, :qte, :total, 'CONFIRMEE', DATE_ADD(NOW(), INTERVAL 1 DAY))",
            [':oid' => $offreId, ':cid' => $clientId, ':qte' => $quantite, ':total' => $total]
        );
        $id = $this->lastInsertId();
        $this->execute("UPDATE offres SET quantite_restante=quantite_restante-:q WHERE offre_id=:id", [':q' => $quantite, ':id' => $offreId]);
        $this->execute("UPDATE clients SET nb_reservations=nb_reservations+1 WHERE client_id=:id", [':id' => $clientId]);
        return ['success' => true, 'id' => $id, 'message' => "Réservation #{$id} créée. Total: {$total} DT."];
    }

    
    public function getByClient(int $clientId): array
    {
        return $this->query(
            "SELECT rv.*, o.titre AS offre_titre, o.prix_reduit,
                    r.nom_commercial AS restaurant, u.telephone AS tel_restaurant
             FROM reservations rv
             JOIN offres      o  ON o.offre_id      = rv.offre_id
             JOIN restaurants r  ON r.restaurant_id = o.restaurant_id
             JOIN users       u  ON u.user_id       = r.user_id
             WHERE rv.client_id = :cid
             ORDER BY rv.date_reservation DESC",
            [':cid' => $clientId]
        );
    }

    
    public function getByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT rv.*, o.titre AS offre_titre,
                    CONCAT(u.nom,' ',u.prenom) AS client_nom, u.telephone
             FROM reservations rv
             JOIN offres      o  ON o.offre_id      = rv.offre_id
             JOIN clients     c  ON c.client_id     = rv.client_id
             JOIN users       u  ON u.user_id       = c.user_id
             WHERE o.restaurant_id = :rid
             ORDER BY rv.date_reservation DESC",
            [':rid' => $restaurantId]
        );
    }

    
    public function getEnAttenteByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT rv.*, o.titre AS offre_titre,
                    CONCAT(u.nom,' ',u.prenom) AS client_nom, u.telephone
             FROM reservations rv
             JOIN offres  o ON o.offre_id      = rv.offre_id
             JOIN clients c ON c.client_id     = rv.client_id
             JOIN users   u ON u.user_id       = c.user_id
             WHERE o.restaurant_id = :rid AND rv.statut = 'CONFIRMEE'
             ORDER BY rv.date_retrait ASC",
            [':rid' => $restaurantId]
        );
    }

    
    public function changerStatut(int $reservationId, string $statut): bool
    {
        return $this->execute(
            "UPDATE reservations SET statut=:s WHERE reservation_id=:id",
            [':s' => $statut, ':id' => $reservationId]
        );
    }
}

class Don extends Model
{
    protected string $table      = 'dons';
    protected string $primaryKey = 'don_id';

    
    public function proposer(int $produitId, int $restaurantId, int $associationId, int $quantite, string $notes): array
    {
        $produit = $this->queryOne(
            "SELECT quantite_stock, restaurant_id FROM produits WHERE produit_id=:id AND is_disponible=1",
            [':id' => $produitId]
        );
        if (!$produit) return ['success' => false, 'message' => 'Produit introuvable.'];
        if ($produit['restaurant_id'] != $restaurantId) return ['success' => false, 'message' => 'Ce produit ne vous appartient pas.'];
        if ($quantite > $produit['quantite_stock']) return ['success' => false, 'message' => "Stock insuffisant ({$produit['quantite_stock']} disponibles)."];

        $this->execute(
            "INSERT INTO dons (produit_id, restaurant_id, association_id, quantite, statut, notes)
             VALUES (:pid, :rid, :aid, :qte, 'PROPOSE', :notes)",
            [':pid' => $produitId, ':rid' => $restaurantId, ':aid' => $associationId, ':qte' => $quantite, ':notes' => $notes]
        );
        $id = $this->lastInsertId();

        
        $this->execute("UPDATE produits SET quantite_stock=quantite_stock-:q WHERE produit_id=:id", [':q' => $quantite, ':id' => $produitId]);
        return ['success' => true, 'id' => $id, 'message' => "Don #{$id} proposé ({$quantite} unités)."];
    }

    
    public function getByAssociation(int $associationId): array
    {
        return $this->query(
            "SELECT d.*, p.nom AS produit_nom, p.categorie,
                    r.nom_commercial AS restaurant, u.telephone AS tel_restaurant
             FROM dons d
             JOIN produits    p ON p.produit_id    = d.produit_id
             JOIN restaurants r ON r.restaurant_id = d.restaurant_id
             JOIN users       u ON u.user_id       = r.user_id
             WHERE d.association_id = :aid
             ORDER BY d.date_don DESC",
            [':aid' => $associationId]
        );
    }

    
    public function getByRestaurant(int $restaurantId): array
    {
        return $this->query(
            "SELECT d.*, p.nom AS produit_nom, a.nom_association
             FROM dons d
             JOIN produits    p ON p.produit_id    = d.produit_id
             JOIN associations a ON a.association_id = d.association_id
             WHERE d.restaurant_id = :rid
             ORDER BY d.date_don DESC",
            [':rid' => $restaurantId]
        );
    }

    
    public function changerStatut(int $donId, int $associationId, string $statut): bool
    {
        $extra = $statut === 'RECUPERE' ? ", date_recuperation=NOW()" : "";
        return $this->execute(
            "UPDATE dons SET statut=:s {$extra} WHERE don_id=:id AND association_id=:aid",
            [':s' => $statut, ':id' => $donId, ':aid' => $associationId]
        );
    }

    
    public function getStats(): array
    {
        return $this->queryOne(
            "SELECT
                COUNT(*)                                                   AS total_dons,
                COALESCE(SUM(quantite),0)                                  AS total_produits,
                COALESCE(SUM(CASE WHEN statut='RECUPERE' THEN quantite ELSE 0 END),0) AS produits_distribues,
                COUNT(DISTINCT association_id)                             AS associations_beneficiaires
             FROM dons"
        ) ?? [];
    }
}
