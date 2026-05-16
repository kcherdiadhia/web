<?php

require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Produit.php'; // Restaurant, Association, Don classes are in here

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function loginForm(): void
    {
        if (self::isLoggedIn()) { self::redirectByRole(); }
        $pageTitle = 'Connexion';
        require_once ROOT_PATH . '/views/auth/login.php';
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->loginForm(); return; }

        if (!self::verifyCsrf($_POST['csrf_token'] ?? '')) {
            self::setFlash('error', 'Token de sécurité invalide. Réessayez.');
            header('Location: ' . BASE_URL . '/login'); exit;
        }

        $email    = filter_input(INPUT_POST, 'email',    FILTER_SANITIZE_EMAIL) ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            self::setFlash('error', 'Email et mot de passe requis.');
            header('Location: ' . BASE_URL . '/login'); exit;
        }

        $user = $this->userModel->authenticate($email, $password);
        if (!$user) {
            self::setFlash('error', 'Email ou mot de passe incorrect.');
            header('Location: ' . BASE_URL . '/login'); exit;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']    = (int) $user['user_id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_nom']   = trim($user['nom'] . ' ' . $user['prenom']);
        $_SESSION['logged_in']  = true;
        $_SESSION['login_time'] = time();

        self::loadProfileId($user['user_id'], $user['role']);
        self::setFlash('success', 'Bienvenue, ' . trim($user['nom'] . ' ' . $user['prenom']) . ' !');
        self::redirectByRole();
    }

    public function registerForm(): void
    {
        if (self::isLoggedIn()) { self::redirectByRole(); }
        $pageTitle = 'Inscription';
        require_once ROOT_PATH . '/views/auth/register.php';
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->registerForm(); return; }

        if (!self::verifyCsrf($_POST['csrf_token'] ?? '')) {
            self::setFlash('error', 'Token de sécurité invalide.');
            header('Location: ' . BASE_URL . '/register'); exit;
        }

        $email   = filter_input(INPUT_POST, 'email',  FILTER_SANITIZE_EMAIL) ?? '';
        $pass    = $_POST['password']         ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $role    = strtoupper($_POST['role']  ?? '');
        $nom     = trim($_POST['nom']         ?? '');
        $prenom  = trim($_POST['prenom']      ?? '');

        $errors = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))       $errors[] = 'Adresse email invalide.';
        if (strlen($pass) < 8)                                $errors[] = 'Mot de passe : 8 caractères minimum.';
        if ($pass !== $confirm)                               $errors[] = 'Les mots de passe ne correspondent pas.';
        if (!in_array($role, ['CLIENT','RESTAURANT','ASSOCIATION'])) $errors[] = 'Rôle invalide.';
        if (empty($nom))                                      $errors[] = 'Le nom est obligatoire.';
        if ($this->userModel->emailExists($email))            $errors[] = 'Cet email est déjà utilisé.';

        if (!empty($errors)) {
            $_SESSION['errors']    = $errors;
            $_SESSION['form_data'] = ['email' => $email, 'role' => $role, 'nom' => $nom, 'prenom' => $prenom];
            header('Location: ' . BASE_URL . '/register'); exit;
        }

        $userId = $this->userModel->create([
            'email'        => $email,
            'password'     => $pass,
            'role'         => $role,
            'nom'          => $nom,
            'prenom'       => $prenom,
            'telephone'    => $_POST['telephone']   ?? null,
            'adresse'      => $_POST['adresse']     ?? null,
            'ville'        => $_POST['ville']       ?? null,
            'code_postal'  => $_POST['code_postal'] ?? null,
        ]);

        if (!$userId) {
            self::setFlash('error', 'Erreur lors de la création du compte. Réessayez.');
            header('Location: ' . BASE_URL . '/register'); exit;
        }

        // Load all models needed for profile creation
        require_once ROOT_PATH . '/models/Produit.php'; // Contains Restaurant & Association
        $this->createRoleProfile($userId, $role, $_POST);

        session_regenerate_id(true);
        $_SESSION['user_id']    = $userId;
        $_SESSION['user_email'] = strtolower($email);
        $_SESSION['user_role']  = $role;
        $_SESSION['user_nom']   = ucfirst(strtolower($nom)) . ' ' . ucfirst(strtolower($prenom));
        $_SESSION['logged_in']  = true;
        $_SESSION['login_time'] = time();

        self::setFlash('success', 'Bienvenue sur COOLTIME ! Votre compte a été créé avec succès.');
        self::redirectByRole();
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/login'); exit;
    }

    // ─── Helpers statiques ────────────────────────────────────────────────

    public static function isLoggedIn(): bool
    {
        return !empty($_SESSION['logged_in']) && !empty($_SESSION['user_id']);
    }

    public static function checkSession(): bool
    {
        if (!self::isLoggedIn()) return false;
        if (time() - ($_SESSION['login_time'] ?? 0) > SESSION_LIFETIME) {
            session_unset(); session_destroy(); return false;
        }
        $_SESSION['login_time'] = time();
        return true;
    }

    public static function requireLogin(): void
    {
        if (!self::checkSession()) {
            $_SESSION['redirect_after'] = $_SERVER['REQUEST_URI'] ?? '/';
            header('Location: ' . BASE_URL . '/login'); exit;
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();
        if (!in_array($_SESSION['user_role'] ?? '', $roles)) {
            http_response_code(403);
            $pageTitle = 'Accès refusé';
            require_once ROOT_PATH . '/views/errors/403.php'; exit;
        }
        if (empty($_SESSION['profile_id']) && !empty($_SESSION['user_id'])) {
            self::loadProfileId((int)$_SESSION['user_id'], $_SESSION['user_role'] ?? '');
        }
    }

    public static function generateCsrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function setFlash(string $type, string $msg): void
    {
        $_SESSION[$type] = $msg;
    }

    // ─── Privés ───────────────────────────────────────────────────────────

    public static function verifyCsrf(string $token): bool
    {
        return !empty($_SESSION['csrf_token']) &&
               hash_equals($_SESSION['csrf_token'], $token);
    }

    private static function redirectByRole(): void
    {
        $map = [
            'CLIENT'      => '/dashboard/client',
            'RESTAURANT'  => '/dashboard/restaurant',
            'ASSOCIATION' => '/dashboard/association',
            'ADMIN'       => '/admin',
        ];
        header('Location: ' . BASE_URL . ($map[$_SESSION['user_role']] ?? '/')); exit;
    }

    private static function loadProfileId(int $userId, string $role): void
    {
        $db = Database::getInstance();
        switch ($role) {
            case 'CLIENT':
                $row = $db->prepare("SELECT client_id FROM clients WHERE user_id=:uid");
                $row->execute([':uid' => $userId]);
                $_SESSION['profile_id'] = (int)($row->fetchColumn() ?: 0);
                break;
            case 'RESTAURANT':
                $row = $db->prepare("SELECT restaurant_id FROM restaurants WHERE user_id=:uid");
                $row->execute([':uid' => $userId]);
                $_SESSION['profile_id'] = (int)($row->fetchColumn() ?: 0);
                break;
            case 'ASSOCIATION':
                $row = $db->prepare("SELECT association_id FROM associations WHERE user_id=:uid");
                $row->execute([':uid' => $userId]);
                $_SESSION['profile_id'] = (int)($row->fetchColumn() ?: 0);
                break;
        }
    }

    private function createRoleProfile(int $userId, string $role, array $post): void
    {
        switch ($role) {
            case 'RESTAURANT':
                $m  = new Restaurant();
                $id = $m->create($userId, $post);
                $_SESSION['profile_id'] = (int)($id ?? 0);
                break;
            case 'ASSOCIATION':
                $m  = new Association();
                $id = $m->create($userId, $post);
                $_SESSION['profile_id'] = (int)($id ?? 0);
                break;
            case 'CLIENT':
            default:
                $db   = Database::getInstance();
                $stmt = $db->prepare("INSERT INTO clients (user_id, preferences) VALUES (:uid, :pref)");
                $stmt->execute([':uid' => $userId, ':pref' => $post['preferences'] ?? null]);
                $_SESSION['profile_id'] = (int) $db->lastInsertId();
                break;
        }
    }
}
