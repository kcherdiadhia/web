<?php

require_once ROOT_PATH . '/models/User.php';

class ProfilController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ─── Afficher le formulaire de profil ─────────────────────────────────
    public function index(): void
    {
        AuthController::requireLogin();

        // Récupère les données actuelles de l'utilisateur connecté
        $user      = $this->userModel->findById((int)$_SESSION['user_id']);
        $pageTitle = 'Mon Profil';
        require_once ROOT_PATH . '/views/profil/index.php';
    }

    // ─── Modifier le profil (nom, prénom, téléphone, adresse...) ──────────
    public function modifier(): void
    {
        AuthController::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Vérification du token CSRF pour sécuriser le formulaire
        if (!AuthController::verifyCsrf($_POST['csrf_token'] ?? '')) {
            AuthController::setFlash('error', 'Token de sécurité invalide. Réessayez.');
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Récupération et nettoyage des données du formulaire
        $nom     = trim(filter_input(INPUT_POST, 'nom',     FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        $prenom  = trim(filter_input(INPUT_POST, 'prenom',  FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        $tel     = trim(filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        $adresse = trim(filter_input(INPUT_POST, 'adresse', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        $ville   = trim(filter_input(INPUT_POST, 'ville',   FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
        $cp      = trim(filter_input(INPUT_POST, 'code_postal', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');

        // Validation : le nom est obligatoire
        if (empty($nom)) {
            AuthController::setFlash('error', 'Le nom est obligatoire.');
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Mise à jour en base de données
        $ok = $this->userModel->updateProfile((int)$_SESSION['user_id'], [
            'nom'        => ucfirst(strtolower($nom)),
            'prenom'     => ucfirst(strtolower($prenom)),
            'telephone'  => $tel    ?: null,
            'adresse'    => $adresse ?: null,
            'ville'      => $ville   ?: null,
            'code_postal'=> $cp      ?: null,
        ]);

        if ($ok) {
            // Met à jour le nom affiché dans la session
            $_SESSION['user_nom'] = ucfirst(strtolower($nom)) . ' ' . ucfirst(strtolower($prenom));
            AuthController::setFlash('success', 'Profil mis à jour avec succès !');
        } else {
            AuthController::setFlash('error', 'Erreur lors de la mise à jour. Réessayez.');
        }

        header('Location: ' . BASE_URL . '/profil'); exit;
    }

    // ─── Supprimer le compte ───────────────────────────────────────────────
    public function supprimer(): void
    {
        AuthController::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Vérification CSRF
        if (!AuthController::verifyCsrf($_POST['csrf_token'] ?? '')) {
            AuthController::setFlash('error', 'Token de sécurité invalide.');
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Demande confirmation par mot de passe avant suppression
        $password = $_POST['password_confirm'] ?? '';
        $user     = $this->userModel->findById((int)$_SESSION['user_id']);

        // Vérifie que le mot de passe saisi est correct
        if (!$user || !password_verify($password, $user['password_hash'])) {
            AuthController::setFlash('error', 'Mot de passe incorrect. Suppression annulée.');
            header('Location: ' . BASE_URL . '/profil'); exit;
        }

        // Suppression du compte (CASCADE supprime aussi clients/restaurants/associations)
        $ok = $this->userModel->delete((int)$_SESSION['user_id']);

        if ($ok) {
            // Détruit la session et redirige vers l'accueil
            session_unset();
            session_destroy();
            header('Location: ' . BASE_URL . '/?compte=supprime'); exit;
        } else {
            AuthController::setFlash('error', 'Erreur lors de la suppression. Réessayez.');
            header('Location: ' . BASE_URL . '/profil'); exit;
        }
    }
}
