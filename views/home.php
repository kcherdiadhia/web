<?php include __DIR__ . '/layout/header.php'; ?>

<!-- Hero -->
<section class="grid lg:grid-cols-2 gap-12 items-center py-10">
  <div>
    <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full font-semibold text-sm">
      <i class="fa-solid fa-seedling mr-1"></i>Anti-gaspillage alimentaire
    </span>
    <h1 class="text-5xl font-bold mt-6 leading-tight">
      Sauvez des repas,<br>
      <span class="text-emerald-500">économisez de l'argent.</span>
    </h1>
    <p class="text-slate-500 text-xl mt-6">
      CoolTime connecte restaurants, clients et associations pour lutter contre le gaspillage alimentaire en Tunisie.
    </p>
    <div class="flex gap-4 mt-10 flex-wrap">
      <a href="<?= BASE_URL ?>/offres"
         class="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-4 rounded-2xl shadow-lg transition hover:scale-105 font-semibold">
        <i class="fa-solid fa-tags mr-2"></i>Explorer les offres
      </a>
      <a href="<?= BASE_URL ?>/register"
         class="border border-slate-300 px-8 py-4 rounded-2xl hover:bg-white transition font-semibold">
        <i class="fa-solid fa-user-plus mr-2"></i>Créer un compte
      </a>
    </div>
  </div>

  <div class="bg-white rounded-[40px] shadow-2xl p-10">
    <div class="grid grid-cols-2 gap-6">
      <div class="bg-slate-100 rounded-3xl p-6">
        <p class="text-slate-500 text-sm font-medium">Restaurants</p>
        <h2 class="text-4xl font-bold mt-2">+50</h2>
        <p class="text-slate-400 text-xs mt-1">partenaires actifs</p>
      </div>
      <div class="bg-emerald-500 text-white rounded-3xl p-6">
        <p class="opacity-80 text-sm font-medium">Offres</p>
        <h2 class="text-4xl font-bold mt-2">340</h2>
        <p class="opacity-70 text-xs mt-1">disponibles aujourd'hui</p>
      </div>
      <div class="bg-purple-500 text-white rounded-3xl p-6">
        <p class="opacity-80 text-sm font-medium">Réservations</p>
        <h2 class="text-4xl font-bold mt-2">1.2K</h2>
        <p class="opacity-70 text-xs mt-1">repas sauvés</p>
      </div>
      <div class="bg-slate-900 text-white rounded-3xl p-6">
        <p class="opacity-80 text-sm font-medium">Dons</p>
        <h2 class="text-4xl font-bold mt-2">+24%</h2>
        <p class="opacity-70 text-xs mt-1">aux associations</p>
      </div>
    </div>
  </div>
</section>

<!-- Offres récentes -->
<?php if (!empty($offresActives)): ?>
<section class="mt-16">
  <div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold">Offres du moment</h2>
    <a href="<?= BASE_URL ?>/offres" class="text-emerald-600 hover:underline font-medium text-sm">
      Voir tout <i class="fa-solid fa-arrow-right ml-1"></i>
    </a>
  </div>
  <div class="grid md:grid-cols-3 gap-6">
    <?php foreach (array_slice($offresActives, 0, 3) as $offre): ?>
      <div class="bg-white rounded-3xl shadow-md hover:shadow-xl transition p-6 flex flex-col gap-3">
        <div class="flex justify-between items-start">
          <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full font-semibold">
            <?= htmlspecialchars($offre['categorie'] ?? 'Divers') ?>
          </span>
          <span class="text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full font-bold">
            -<?= number_format($offre['pourcentage_reduction'] ?? 0, 0) ?>%
          </span>
        </div>
        <h3 class="font-bold text-lg leading-tight"><?= htmlspecialchars($offre['titre']) ?></h3>
        <p class="text-slate-500 text-sm"><?= htmlspecialchars($offre['restaurant_nom'] ?? '') ?></p>
        <div class="flex items-center justify-between mt-auto pt-3 border-t border-slate-100">
          <div>
            <span class="text-2xl font-bold text-emerald-600"><?= number_format($offre['prix_reduit'], 2) ?> DT</span>
            <span class="text-slate-400 line-through ml-2 text-sm"><?= number_format($offre['prix_normal'] ?? 0, 2) ?> DT</span>
          </div>
          <span class="text-xs text-slate-400">
            <i class="fa-solid fa-box mr-1"></i><?= $offre['quantite_restante'] ?> restants
          </span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- Comment ça marche -->
<section class="mt-20 bg-white rounded-[32px] shadow-xl p-12">
  <h2 class="text-3xl font-bold text-center mb-12">Comment ça marche ?</h2>
  <div class="grid md:grid-cols-3 gap-10 text-center">
    <div>
      <div class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl mx-auto mb-4">
        <i class="fa-solid fa-store"></i>
      </div>
      <h3 class="font-bold text-lg mb-2">Les restaurants publient</h3>
      <p class="text-slate-500 text-sm">Les restaurants ajoutent leurs invendus à prix réduit.</p>
    </div>
    <div>
      <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-purple-600 text-2xl mx-auto mb-4">
        <i class="fa-solid fa-cart-shopping"></i>
      </div>
      <h3 class="font-bold text-lg mb-2">Les clients réservent</h3>
      <p class="text-slate-500 text-sm">Trouvez des offres près de chez vous et réservez en un clic.</p>
    </div>
    <div>
      <div class="w-16 h-16 rounded-2xl bg-orange-100 flex items-center justify-center text-orange-600 text-2xl mx-auto mb-4">
        <i class="fa-solid fa-hand-holding-heart"></i>
      </div>
      <h3 class="font-bold text-lg mb-2">Les associations bénéficient</h3>
      <p class="text-slate-500 text-sm">Les surplus non réservés sont proposés aux associations caritatives.</p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
