<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-emerald-400 text-2xl">
    <i class="fa-solid fa-shield-halved"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Administration</h1>
    <p class="text-slate-500">Tableau de bord général</p>
  </div>
</div>

<!-- Stats utilisateurs -->
<div class="grid md:grid-cols-5 gap-6 mb-10">
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Total utilisateurs</p>
    <h2 class="text-4xl font-bold mt-2"><?= $userStats['total'] ?? 0 ?></h2>
  </div>
  <div class="bg-emerald-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Clients</p>
    <h2 class="text-4xl font-bold mt-2"><?= $userStats['clients'] ?? 0 ?></h2>
  </div>
  <div class="bg-orange-400 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Restaurants</p>
    <h2 class="text-4xl font-bold mt-2"><?= $userStats['restaurants'] ?? 0 ?></h2>
  </div>
  <div class="bg-purple-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Associations</p>
    <h2 class="text-4xl font-bold mt-2"><?= $userStats['associations'] ?? 0 ?></h2>
  </div>
  <div class="bg-slate-900 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Actifs</p>
    <h2 class="text-4xl font-bold mt-2"><?= $userStats['actifs'] ?? 0 ?></h2>
  </div>
</div>

<!-- Stats dons -->
<?php if (!empty($donStats)): ?>
<div class="grid md:grid-cols-4 gap-6 mb-10">
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Total dons</p>
    <h2 class="text-3xl font-bold mt-2"><?= $donStats['total_dons'] ?? 0 ?></h2>
  </div>
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Produits donnés</p>
    <h2 class="text-3xl font-bold mt-2"><?= $donStats['total_produits'] ?? 0 ?></h2>
  </div>
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Distribués</p>
    <h2 class="text-3xl font-bold mt-2 text-emerald-600"><?= $donStats['produits_distribues'] ?? 0 ?></h2>
  </div>
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Associations bénéficiaires</p>
    <h2 class="text-3xl font-bold mt-2"><?= $donStats['associations_beneficiaires'] ?? 0 ?></h2>
  </div>
</div>
<?php endif; ?>

<!-- Navigation admin -->
<div class="flex gap-4 mb-8">
  <a href="<?= BASE_URL ?>/admin/users"
     class="bg-slate-900 hover:bg-slate-700 text-white px-6 py-3 rounded-xl font-semibold transition">
    <i class="fa-solid fa-users mr-2"></i>Gérer les utilisateurs
  </a>
</div>

<!-- Dernières réservations -->
<div class="bg-white rounded-3xl shadow-xl p-8">
  <h2 class="text-xl font-bold mb-6">
    <i class="fa-solid fa-clock text-emerald-500 mr-2"></i>10 dernières réservations
  </h2>
  <?php if (empty($reservations)): ?>
    <p class="text-slate-400 text-center py-8">Aucune réservation.</p>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">#</th>
            <th class="text-left p-4">Client</th>
            <th class="text-left p-4">Restaurant</th>
            <th class="text-left p-4">Montant</th>
            <th class="text-left p-4">Date</th>
            <th class="text-left p-4 rounded-r-xl">Statut</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($reservations as $r): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 text-slate-400">#<?= $r['reservation_id'] ?></td>
              <td class="p-4 font-medium"><?= htmlspecialchars($r['client'] ?? '') ?></td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($r['restaurant'] ?? '') ?></td>
              <td class="p-4 font-semibold text-emerald-600"><?= number_format($r['prix_total'], 2) ?> DT</td>
              <td class="p-4 text-slate-500"><?= date('d/m/Y H:i', strtotime($r['date_reservation'])) ?></td>
              <td class="p-4">
                <?php
                $map = [
                  'CONFIRMEE' => 'bg-emerald-100 text-emerald-700',
                  'RETIREE'   => 'bg-blue-100 text-blue-700',
                  'ANNULEE'   => 'bg-red-100 text-red-700',
                ];
                $cls = $map[$r['statut']] ?? 'bg-slate-100 text-slate-500';
                ?>
                <span class="<?= $cls ?> px-3 py-1 rounded-full text-xs font-semibold">
                  <?= htmlspecialchars($r['statut']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
