<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl">
    <i class="fa-solid fa-user"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Mon Espace Client</h1>
    <p class="text-slate-500">Bonjour, <?= htmlspecialchars($_SESSION['user_nom'] ?? '') ?> !</p>
  </div>
</div>

<!-- Stats -->
<div class="grid md:grid-cols-3 gap-6 mb-10">
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm font-medium">Total réservations</p>
    <h2 class="text-4xl font-bold mt-2 text-slate-800"><?= count($reservations ?? []) ?></h2>
  </div>
  <div class="bg-emerald-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm font-medium">Confirmées</p>
    <h2 class="text-4xl font-bold mt-2">
      <?= count(array_filter($reservations ?? [], fn($r) => $r['statut'] === 'CONFIRMEE')) ?>
    </h2>
  </div>
  <div class="bg-slate-900 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm font-medium">Retirées</p>
    <h2 class="text-4xl font-bold mt-2">
      <?= count(array_filter($reservations ?? [], fn($r) => $r['statut'] === 'RETIREE')) ?>
    </h2>
  </div>
</div>

<!-- Offres disponibles -->
<?php if (!empty($offresActives)): ?>
<div class="bg-white rounded-3xl shadow-xl p-8 mb-8">
  <div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Offres disponibles</h2>
    <a href="<?= BASE_URL ?>/offres" class="text-emerald-600 hover:underline text-sm font-medium">
      Voir tout <i class="fa-solid fa-arrow-right ml-1"></i>
    </a>
  </div>
  <div class="grid md:grid-cols-2 gap-4">
    <?php foreach (array_slice($offresActives, 0, 4) as $offre): ?>
      <div class="border border-slate-200 rounded-2xl p-4 flex justify-between items-center gap-4">
        <div>
          <p class="font-semibold"><?= htmlspecialchars($offre['titre']) ?></p>
          <p class="text-sm text-slate-500"><?= htmlspecialchars($offre['restaurant_nom'] ?? '') ?></p>
          <div class="flex gap-2 mt-1">
            <span class="text-emerald-600 font-bold"><?= number_format($offre['prix_reduit'], 2) ?> DT</span>
            <span class="text-slate-400 line-through text-sm"><?= number_format($offre['prix_normal'] ?? 0, 2) ?> DT</span>
          </div>
        </div>
        <form method="POST" action="<?= BASE_URL ?>/reserver" class="shrink-0">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
          <input type="hidden" name="offre_id" value="<?= $offre['offre_id'] ?>">
          <input type="hidden" name="quantite" value="1">
          <button type="submit"
                  class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
            Réserver
          </button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Mes réservations -->
<div class="bg-white rounded-3xl shadow-xl p-8">
  <h2 class="text-2xl font-bold mb-6">Mes réservations</h2>
  <?php if (empty($reservations)): ?>
    <div class="text-center py-12 text-slate-400">
      <i class="fa-solid fa-calendar-xmark text-4xl mb-3"></i>
      <p>Aucune réservation pour le moment.</p>
      <a href="<?= BASE_URL ?>/offres" class="mt-4 inline-block text-emerald-600 hover:underline font-medium">
        Explorer les offres →
      </a>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">Offre</th>
            <th class="text-left p-4">Restaurant</th>
            <th class="text-left p-4">Quantité</th>
            <th class="text-left p-4">Total</th>
            <th class="text-left p-4">Date retrait</th>
            <th class="text-left p-4 rounded-r-xl">Statut</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($reservations as $r): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 font-medium"><?= htmlspecialchars($r['offre_titre']) ?></td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($r['restaurant'] ?? '') ?></td>
              <td class="p-4"><?= $r['quantite'] ?></td>
              <td class="p-4 font-semibold text-emerald-600"><?= number_format($r['prix_total'], 2) ?> DT</td>
              <td class="p-4 text-slate-500"><?= date('d/m/Y', strtotime($r['date_retrait'] ?? 'now')) ?></td>
              <td class="p-4">
                <?php
                $statusMap = [
                  'CONFIRMEE' => ['bg-emerald-100 text-emerald-700', 'Confirmée'],
                  'RETIREE'   => ['bg-blue-100 text-blue-700', 'Retirée'],
                  'ANNULEE'   => ['bg-red-100 text-red-700', 'Annulée'],
                ];
                [$cls, $lbl] = $statusMap[$r['statut']] ?? ['bg-slate-100 text-slate-600', $r['statut']];
                ?>
                <span class="<?= $cls ?> px-3 py-1 rounded-full text-xs font-semibold"><?= $lbl ?></span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
