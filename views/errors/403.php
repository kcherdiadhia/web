<?php include ROOT_PATH . '/views/layout/header.php'; ?>
<div class="flex flex-col items-center justify-center py-24 text-center">
  <div class="text-7xl mb-6">🚫</div>
  <h1 class="text-5xl font-bold text-red-500 mb-4">403 — Accès refusé</h1>
  <p class="text-slate-500 text-lg mb-8">Vous n'avez pas les droits pour accéder à cette page.</p>
  <a href="<?= BASE_URL ?>/"
     class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-4 rounded-2xl font-semibold transition">
    ← Retour à l'accueil
  </a>
</div>
<?php include ROOT_PATH . '/views/layout/footer.php'; ?>
