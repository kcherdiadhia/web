<?php

require_once ROOT_PATH . '/models/Offre.php';
require_once ROOT_PATH . '/models/Produit.php';

class OffreController
{
    private Offre   $offreModel;
    private Produit $produitModel;

    public function __construct()
    {
        $this->offreModel   = new Offre();
        $this->produitModel = new Produit();
    }

    
    public function index(): void
    {
        $filtres = array_filter([
            'ville'     => filter_input(INPUT_GET, 'ville',      FILTER_SANITIZE_SPECIAL_CHARS),
            'categorie' => filter_input(INPUT_GET, 'categorie',  FILTER_SANITIZE_SPECIAL_CHARS),
            'prix_max'  => filter_input(INPUT_GET, 'prix_max',   FILTER_VALIDATE_FLOAT),
            'recherche' => filter_input(INPUT_GET, 'recherche',  FILTER_SANITIZE_SPECIAL_CHARS),
        ]);
        $offres    = $this->offreModel->getActives($filtres);
        $pageTitle = 'Offres Anti-Gaspillage';
        require_once ROOT_PATH . '/views/offres/index.php';
    }

    
    public function create(): void
    {
        AuthController::requireRole('RESTAURANT');
        $restaurantId = (int)($_SESSION['profile_id'] ?? 0);

        if ($restaurantId === 0) {
            AuthController::setFlash('error', 'Profil restaurant introuvable (profile_id=0). Reconnectez-vous.');
            header('Location: ' . BASE_URL . '/logout'); exit;
        }
        $produitId = (int)($_POST['produit_id'] ?? 0);

        try {
            $result = $this->offreModel->creerPHP($produitId, $restaurantId, [
                'titre'           => filter_input(INPUT_POST, 'titre',       FILTER_SANITIZE_SPECIAL_CHARS),
                'description'     => filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS) ?? '',
                'prix_reduit'     => filter_input(INPUT_POST, 'prix_reduit', FILTER_VALIDATE_FLOAT),
                'quantite_limite' => (int)($_POST['quantite_limite'] ?? 1),
                'date_fin'        => $_POST['date_fin'] ?? '',
            ]);
            AuthController::setFlash($result['success'] ? 'success' : 'error', $result['message']);
        } catch (PDOException $e) {
            AuthController::setFlash('error', 'Erreur SQL : ' . $e->getMessage());
        }
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }

    
    public function annuler(int $id): void
    {
        AuthController::requireRole('RESTAURANT');
        $this->offreModel->annuler($id, (int)$_SESSION['profile_id']);
        AuthController::setFlash('success', 'Offre annulée.');
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }
}

class ReservationController
{
    private Reservation $model;

    public function __construct() { $this->model = new Reservation(); }

    
    public function reserver(): void
    {
        AuthController::requireRole('CLIENT');
        $result = $this->model->reserver(
            (int)($_POST['offre_id']  ?? 0),
            (int)($_SESSION['profile_id'] ?? 0),
            max(1, (int)($_POST['quantite'] ?? 1))
        );
        AuthController::setFlash($result['success'] ? 'success' : 'error', $result['message']);
        header('Location: ' . BASE_URL . '/mes-reservations'); exit;
    }

    
    public function mesReservations(): void
    {
        AuthController::requireRole('CLIENT');
        $reservations = $this->model->getByClient((int)$_SESSION['profile_id']);
        $pageTitle    = 'Mes Réservations';
        require_once ROOT_PATH . '/views/reservations/index.php';
    }

    
    public function annuler(int $id): void
    {
        AuthController::requireRole('CLIENT');
        $this->model->changerStatut($id, 'ANNULEE');
        AuthController::setFlash('success', 'Réservation annulée.');
        header('Location: ' . BASE_URL . '/mes-reservations'); exit;
    }

    
    public function confirmerRetrait(int $id): void
    {
        AuthController::requireRole('RESTAURANT');
        $this->model->changerStatut($id, 'RETIREE');
        AuthController::setFlash('success', 'Réservation marquée comme retirée ✅');
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }
}

class DonController
{
    private Don $model;

    public function __construct() { $this->model = new Don(); }

    
    public function proposer(): void
    {
        AuthController::requireRole('RESTAURANT');
        $result = $this->model->proposer(
            (int)($_POST['produit_id']    ?? 0),
            (int)($_SESSION['profile_id'] ?? 0),
            (int)($_POST['association_id']?? 0),
            (int)($_POST['quantite']      ?? 0),
            filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_SPECIAL_CHARS) ?? ''
        );
        AuthController::setFlash($result['success'] ? 'success' : 'error', $result['message']);
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }

    
    public function mesDons(): void
    {
        AuthController::requireRole('ASSOCIATION');
        $dons      = $this->model->getByAssociation((int)$_SESSION['profile_id']);
        $pageTitle = 'Mes Dons Reçus';
        require_once ROOT_PATH . '/views/dons/index.php';
    }

    
    public function accepter(int $id): void
    {
        AuthController::requireRole('ASSOCIATION');
        $this->model->changerStatut($id, (int)$_SESSION['profile_id'], 'ACCEPTE');
        AuthController::setFlash('success', 'Don accepté avec succès.');
        header('Location: ' . BASE_URL . '/mes-dons'); exit;
    }

    
    public function recuperer(int $id): void
    {
        AuthController::requireRole('ASSOCIATION');
        $this->model->changerStatut($id, (int)$_SESSION['profile_id'], 'RECUPERE');
        AuthController::setFlash('success', 'Don marqué comme récupéré 🤝');
        header('Location: ' . BASE_URL . '/mes-dons'); exit;
    }

    
    public function refuser(int $id): void
    {
        AuthController::requireRole('ASSOCIATION');
        $this->model->changerStatut($id, (int)$_SESSION['profile_id'], 'REFUSE');
        AuthController::setFlash('success', 'Don refusé. Le stock a été remis.');
        header('Location: ' . BASE_URL . '/mes-dons'); exit;
    }
}

class ProduitController
{
    private Produit $model;

    public function __construct() { $this->model = new Produit(); }

    
    public function ajouter(): void
    {
        AuthController::requireRole('RESTAURANT');
        $restaurantId = (int)($_SESSION['profile_id'] ?? 0);

        if ($restaurantId === 0) {
            AuthController::setFlash('error', 'Profil restaurant introuvable. Veuillez vous déconnecter et vous reconnecter.');
            header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
        }

        $nom        = filter_input(INPUT_POST, 'nom',         FILTER_SANITIZE_SPECIAL_CHARS);
        $prixNormal = filter_input(INPUT_POST, 'prix_normal', FILTER_VALIDATE_FLOAT);

        // Validations explicites avant d'insérer
        if (empty($nom)) {
            AuthController::setFlash('error', 'Le nom du produit est obligatoire.');
            header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
        }
        if ($prixNormal === false || $prixNormal <= 0) {
            AuthController::setFlash('error', 'Le prix normal doit être un nombre positif.');
            header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
        }

        try {
            $id = $this->model->create($restaurantId, [
                'nom'             => $nom,
                'description'     => filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS),
                'categorie'       => filter_input(INPUT_POST, 'categorie',   FILTER_SANITIZE_SPECIAL_CHARS),
                'prix_normal'     => $prixNormal,
                'quantite_stock'  => (int)($_POST['quantite_stock']  ?? 0),
                'date_expiration' => !empty($_POST['date_expiration']) ? $_POST['date_expiration'] : null,
            ]);
            AuthController::setFlash($id ? 'success' : 'error', $id ? 'Produit ajouté avec succès !' : 'Erreur lors de l\'ajout. Vérifiez les logs WAMP (php_error.log).');
        } catch (PDOException $e) {
            AuthController::setFlash('error', 'Erreur SQL : ' . $e->getMessage());
        }
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }

    
    public function desactiver(int $id): void
    {
        AuthController::requireRole('RESTAURANT');
        $this->model->desactiver($id, (int)$_SESSION['profile_id']);
        AuthController::setFlash('success', 'Produit désactivé.');
        header('Location: ' . BASE_URL . '/dashboard/restaurant'); exit;
    }
}

class DashboardController
{
    
    public function client(): void
    {
        AuthController::requireRole('CLIENT');
        $clientId     = (int)$_SESSION['profile_id'];
        $offreModel   = new Offre();
        $resaModel    = new Reservation();
        $offresActives = $offreModel->getActives();
        $reservations  = $resaModel->getByClient($clientId);
        $pageTitle     = 'Mon Espace Client';
        require_once ROOT_PATH . '/views/dashboard/client.php';
    }

    
    public function restaurant(): void
    {
        AuthController::requireRole('RESTAURANT');
        $restaurantId  = (int)$_SESSION['profile_id'];
        $restoModel    = new Restaurant();
        $produitModel  = new Produit();
        $offreModel    = new Offre();
        $resaModel     = new Reservation();
        $donModel      = new Don();
        $assocModel    = new Association();

        $restaurant         = $restoModel->findById($restaurantId);
        $stats              = $restoModel->getStats($restaurantId);
        $produits           = $produitModel->getByRestaurant($restaurantId);
        $produitsExpire     = $produitModel->getExpirantBientot($restaurantId);
        $offres             = $offreModel->getByRestaurant($restaurantId);
        $reservationsAttente= $resaModel->getEnAttenteByRestaurant($restaurantId);
        $dons               = $donModel->getByRestaurant($restaurantId);
        $associations       = $assocModel->getAllVerifiees();
        $pageTitle          = 'Espace Restaurant';
        require_once ROOT_PATH . '/views/dashboard/restaurant.php';
    }

    
    public function association(): void
    {
        AuthController::requireRole('ASSOCIATION');
        $associationId = (int)$_SESSION['profile_id'];
        $donModel      = new Don();
        $assocModel    = new Association();

        $association   = $assocModel->findById($associationId);
        $dons          = $donModel->getByAssociation($associationId);
        $stats = [
            'proposes'   => count(array_filter($dons, fn($d) => $d['statut'] === 'PROPOSE')),
            'acceptes'   => count(array_filter($dons, fn($d) => $d['statut'] === 'ACCEPTE')),
            'recuperes'  => count(array_filter($dons, fn($d) => $d['statut'] === 'RECUPERE')),
            'total_qte'  => array_sum(array_column(
                array_filter($dons, fn($d) => in_array($d['statut'], ['ACCEPTE','RECUPERE'])),
                'quantite'
            )),
        ];
        $pageTitle = 'Espace Association';
        require_once ROOT_PATH . '/views/dashboard/association.php';
    }
}

class AdminController
{
    private User $userModel;

    public function __construct() { $this->userModel = new User(); }

    
    public function index(): void
    {
        AuthController::requireRole('ADMIN');
        $db        = Database::getInstance();
        $userStats = $this->userModel->getStats();
        $donStats  = (new Don())->getStats();

        $reservations = $db->query(
            "SELECT rv.reservation_id, rv.date_reservation, rv.statut, rv.prix_total,
                    CONCAT(u.nom,' ',u.prenom) AS client, r.nom_commercial AS restaurant
             FROM reservations rv
             JOIN clients      c  ON c.client_id      = rv.client_id
             JOIN users        u  ON u.user_id        = c.user_id
             JOIN offres       o  ON o.offre_id       = rv.offre_id
             JOIN restaurants  r  ON r.restaurant_id  = o.restaurant_id
             ORDER BY rv.date_reservation DESC LIMIT 10"
        )->fetchAll();

        $pageTitle = 'Administration';
        require_once ROOT_PATH . '/views/admin/dashboard.php';
    }

    
    public function users(): void
    {
        AuthController::requireRole('ADMIN');
        $page  = max(1, (int)($_GET['page'] ?? 1));
        $role  = filter_input(INPUT_GET, 'role', FILTER_SANITIZE_SPECIAL_CHARS) ?? '';
        $users = $this->userModel->getPaginated($page, 20, $role);
        $total = $this->userModel->count($role ? "role='{$role}'" : '');
        $pageTitle = 'Gestion Utilisateurs';
        require_once ROOT_PATH . '/views/admin/users.php';
    }

    
    public function toggleUser(int $id): void
    {
        AuthController::requireRole('ADMIN');
        $this->userModel->toggleActive($id);
        header('Location: ' . BASE_URL . '/admin/users'); exit;
    }
}
