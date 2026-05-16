<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('ROOT_PATH', __DIR__);

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/config/Database.php';

require_once ROOT_PATH . '/models/Model.php';
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Offre.php';    // contains Reservation, Don
require_once ROOT_PATH . '/models/Produit.php';  // contains Restaurant, Association
require_once ROOT_PATH . '/controllers/AuthController.php';
require_once ROOT_PATH . '/controllers/OffreController.php'; // contains all other controllers
require_once ROOT_PATH . '/controllers/ProfilController.php';

// ─── Router ──────────────────────────────────────────────────────────────────

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip subfolder prefix dynamically (works whatever folder name on WAMP/XAMPP)
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($uri, $scriptDir)) {
    $uri = substr($uri, strlen($scriptDir));
}
$uri    = rtrim($uri ?: '/', '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

$routes = [
    // Public
    'GET:/'                               => ['HomeController',        'index'],
    'GET:/offres'                         => ['OffreController',       'index'],

    // Auth
    'GET:/login'                          => ['AuthController',        'loginForm'],
    'POST:/login'                         => ['AuthController',        'login'],
    'GET:/register'                       => ['AuthController',        'registerForm'],
    'POST:/register'                      => ['AuthController',        'register'],
    'GET:/logout'                         => ['AuthController',        'logout'],

    // Dashboards
    'GET:/dashboard/client'               => ['DashboardController',   'client'],
    'GET:/dashboard/restaurant'           => ['DashboardController',   'restaurant'],
    'GET:/dashboard/association'          => ['DashboardController',   'association'],

    // Offres
    'POST:/offre/creer'                   => ['OffreController',       'create'],
    'POST:/offre/{id}/annuler'            => ['OffreController',       'annuler'],

    // Réservations
    'POST:/reserver'                      => ['ReservationController', 'reserver'],
    'GET:/mes-reservations'               => ['ReservationController', 'mesReservations'],
    'POST:/reservation/{id}/annuler'      => ['ReservationController', 'annuler'],
    'POST:/reservation/{id}/retrait'      => ['ReservationController', 'confirmerRetrait'],

    // Dons
    'POST:/don/proposer'                  => ['DonController',         'proposer'],
    'GET:/mes-dons'                       => ['DonController',         'mesDons'],
    'POST:/don/{id}/accepter'             => ['DonController',         'accepter'],
    'POST:/don/{id}/recuperer'            => ['DonController',         'recuperer'],
    'POST:/don/{id}/refuser'              => ['DonController',         'refuser'],

    // Produits
    'POST:/produit/ajouter'               => ['ProduitController',     'ajouter'],
    'POST:/produit/{id}/desactiver'       => ['ProduitController',     'desactiver'],

    // Admin
    'GET:/admin'                          => ['AdminController',       'index'],
    'GET:/admin/users'                    => ['AdminController',       'users'],
    'POST:/admin/user/{id}/toggle'        => ['AdminController',       'toggleUser'],

    // Profil utilisateur
    'GET:/profil'                         => ['ProfilController',      'index'],
    'POST:/profil/modifier'               => ['ProfilController',      'modifier'],
    'POST:/profil/supprimer'              => ['ProfilController',      'supprimer'],
];

$matched = false;

foreach ($routes as $pattern => $action) {
    $regex = preg_replace('/\{[a-z_]+\}/', '(\d+)', $pattern);
    $regex = '#^' . $regex . '$#';

    if (preg_match($regex, $method . ':' . $uri, $matches)) {
        [$controllerName, $methodName] = $action;
        $params = array_map('intval', array_slice($matches, 1));

        if (!class_exists($controllerName)) {
            http_response_code(500);
            die("Contrôleur introuvable : <strong>{$controllerName}</strong>");
        }

        $controller = new $controllerName();
        call_user_func_array([$controller, $methodName], $params);
        $matched = true;
        break;
    }
}

if (!$matched) {
    // Afficher une vraie page 404 au lieu de rediriger
    http_response_code(404);
    $pageTitle = 'Page introuvable';
    require_once ROOT_PATH . '/views/errors/404.php';
}

// ─── HomeController (inline, simple) ─────────────────────────────────────────

class HomeController
{
    public function index(): void
    {
        $offreModel    = new Offre();
        $offresActives = $offreModel->getActives();
        $pageTitle     = 'Accueil';
        require_once ROOT_PATH . '/views/home.php';
    }
}
