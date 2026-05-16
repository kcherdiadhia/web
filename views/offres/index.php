<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center justify-between mb-8">
  <div>
    <h1 class="text-4xl font-bold">Offres Anti-Gaspillage</h1>
    <p class="text-slate-500 mt-1"><?= count($offres ?? []) ?> offre(s) disponible(s)</p>
  </div>
</div>

<!-- Filtres -->
<form method="GET" action="<?= BASE_URL ?>/offres"
      class="bg-white rounded-2xl shadow p-6 mb-8 grid md:grid-cols-4 gap-4">
  <input type="text" name="recherche" placeholder="🔍 Restaurant ou produit..."
         value="<?= htmlspecialchars($_GET['recherche'] ?? '') ?>"
         class="border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
  <input type="text" name="ville" placeholder="📍 Ville"
         value="<?= htmlspecialchars($_GET['ville'] ?? '') ?>"
         class="border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
  <select name="categorie"
          class="border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
    <option value="">Toutes catégories</option>
    <?php
    $categories = ['Plats cuisinés','Pâtisserie','Fruits & Légumes','Boissons','Épicerie','Autre'];
    foreach ($categories as $cat): ?>
      <option value="<?= $cat ?>" <?= ($_GET['categorie'] ?? '') === $cat ? 'selected' : '' ?>>
        <?= $cat ?>
      </option>
    <?php endforeach; ?>
  </select>
  <div class="flex gap-2">
    <input type="number" name="prix_max" placeholder="Prix max (DT)"
           value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>" min="0" step="0.5"
           class="w-full border border-slate-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <button type="submit"
            class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl transition font-medium shrink-0">
      Filtrer
    </button>
  </div>
</form>

<?php if (empty($offres)): ?>
  <div class="text-center py-20 text-slate-400">
    <i class="fa-solid fa-magnifying-glass text-5xl mb-4"></i>
    <p class="text-xl font-medium">Aucune offre disponible pour le moment.</p>
    <p class="mt-2">Revenez plus tard ou modifiez vos filtres.</p>
  </div>
<?php else: ?>
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($offres as $offre): ?>
      <div class="bg-white rounded-3xl shadow-md hover:shadow-xl transition overflow-hidden flex flex-col">

        <?php if (!empty($offre['image_url'])): ?>
          <img src="<?= htmlspecialchars(BASE_URL . '/public/uploads/' . $offre['image_url']) ?>"
               alt="<?= htmlspecialchars($offre['titre']) ?>"
               class="h-48 w-full object-cover">
        <?php else: ?>
          <div class="h-32 bg-gradient-to-br from-emerald-100 to-emerald-50 flex items-center justify-center text-4xl">
            🍽️
          </div>
        <?php endif; ?>

        <div class="p-6 flex flex-col gap-3 flex-1">
          <div class="flex justify-between items-start">
            <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-semibold">
              <?= htmlspecialchars($offre['categorie'] ?? 'Divers') ?>
            </span>
            <span class="text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full font-bold">
              -<?= number_format($offre['pourcentage_reduction'] ?? 0, 0) ?>%
            </span>
          </div>

          <h3 class="font-bold text-lg leading-tight"><?= htmlspecialchars($offre['titre']) ?></h3>

          <div class="flex items-center gap-2 text-sm text-slate-500">
            <i class="fa-solid fa-store text-emerald-500"></i>
            <?= htmlspecialchars($offre['restaurant_nom'] ?? '') ?>
          </div>

          <?php if (!empty($offre['ville'])): ?>
            <div class="flex items-center gap-2 text-sm text-slate-400">
              <i class="fa-solid fa-location-dot text-slate-400"></i>
              <?= htmlspecialchars($offre['ville']) ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($offre['date_expiration'])): ?>
            <div class="text-xs text-orange-500 flex items-center gap-1">
              <i class="fa-solid fa-clock"></i>
              Expire le <?= date('d/m/Y', strtotime($offre['date_expiration'])) ?>
            </div>
          <?php endif; ?>

          <div class="flex items-center justify-between mt-auto pt-3 border-t border-slate-100">
            <div>
              <span class="text-2xl font-bold text-emerald-600"><?= number_format($offre['prix_reduit'], 2) ?> DT</span>
              <span class="text-slate-400 line-through ml-2 text-sm"><?= number_format($offre['prix_normal'] ?? 0, 2) ?> DT</span>
            </div>
            <span class="text-xs text-slate-400 flex items-center gap-1">
              <i class="fa-solid fa-box"></i><?= $offre['quantite_restante'] ?> restants
            </span>
          </div>

          <?php if (!empty($_SESSION['logged_in']) && ($_SESSION['user_role'] ?? '') === 'CLIENT'): ?>
            <form method="POST" action="<?= BASE_URL ?>/reserver" class="mt-2">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <input type="hidden" name="offre_id" value="<?= $offre['offre_id'] ?>">
              <div class="flex gap-2">
                <input type="number" name="quantite" value="1" min="1" max="<?= $offre['quantite_restante'] ?>"
                       class="w-20 border border-slate-300 rounded-xl px-3 py-2 text-center focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="submit"
                        class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white py-2 rounded-xl font-semibold transition text-sm">
                  <i class="fa-solid fa-cart-plus mr-1"></i>Réserver
                </button>
              </div>
            </form>
          <?php elseif (empty($_SESSION['logged_in'])): ?>
            <a href="<?= BASE_URL ?>/login"
               class="mt-2 block text-center border border-emerald-500 text-emerald-600 hover:bg-emerald-50 py-2 rounded-xl font-semibold transition text-sm">
              Connectez-vous pour réserver
            </a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
