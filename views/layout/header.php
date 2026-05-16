<?php
// Génère un token CSRF si besoin
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$isLoggedIn = !empty($_SESSION['logged_in']);
$userRole   = $_SESSION['user_role'] ?? '';
$userName   = $_SESSION['user_nom']  ?? '';

// Lien dashboard selon le rôle
$dashLink = match($userRole) {
    'CLIENT'      => BASE_URL . '/dashboard/client',
    'RESTAURANT'  => BASE_URL . '/dashboard/restaurant',
    'ASSOCIATION' => BASE_URL . '/dashboard/association',
    'ADMIN'       => BASE_URL . '/admin',
    default       => BASE_URL . '/',
};

// Messages flash
$flashSuccess = $_SESSION['success'] ?? null;
$flashError   = $_SESSION['error']   ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? 'CoolTime') ?> — CoolTime</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-100 font-[Inter] text-slate-800">

<nav class="bg-slate-900 text-white shadow-xl">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <a href="<?= BASE_URL ?>/" class="text-3xl font-bold text-emerald-400 hover:text-emerald-300 transition">CoolTime</a>
    <div class="flex gap-6 items-center text-sm font-medium">
      <a href="<?= BASE_URL ?>/" class="hover:text-emerald-400 transition">Accueil</a>
      <a href="<?= BASE_URL ?>/offres" class="hover:text-emerald-400 transition">Offres</a>
      <?php if ($isLoggedIn): ?>
        <a href="<?= $dashLink ?>" class="hover:text-emerald-400 transition">
          <i class="fa-solid fa-gauge-high mr-1"></i><?= htmlspecialchars($userName) ?>
        </a>
        <a href="<?= BASE_URL ?>/profil" class="hover:text-emerald-400 transition">
          <i class="fa-solid fa-user mr-1"></i>Mon profil
        </a>
        <a href="<?= BASE_URL ?>/logout"
           class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">
          <i class="fa-solid fa-right-from-bracket mr-1"></i>Déconnexion
        </a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>/login"
           class="hover:text-emerald-400 transition">Connexion</a>
        <a href="<?= BASE_URL ?>/register"
           class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl transition">
          S'inscrire
        </a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-10">

<?php if ($flashSuccess): ?>
  <div class="mb-6 bg-emerald-50 border border-emerald-300 text-emerald-800 rounded-2xl px-6 py-4 flex items-center gap-3">
    <i class="fa-solid fa-circle-check text-emerald-500 text-xl"></i>
    <span><?= htmlspecialchars($flashSuccess) ?></span>
  </div>
<?php endif; ?>

<?php if ($flashError): ?>
  <div class="mb-6 bg-red-50 border border-red-300 text-red-800 rounded-2xl px-6 py-4 flex items-center gap-3">
    <i class="fa-solid fa-circle-exclamation text-red-500 text-xl"></i>
    <span><?= htmlspecialchars($flashError) ?></span>
  </div>
<?php endif; ?>

