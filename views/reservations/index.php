<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl">
    <i class="fa-solid fa-calendar-check"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Mes Réservations</h1>
    <p class="text-slate-500"><?= count($reservations ?? []) ?> réservation(s) au total</p>
  </div>
</div>

<div class="bg-white rounded-3xl shadow-xl p-8">
  <?php if (empty($reservations)): ?>
    <div class="text-center py-16 text-slate-400">
      <i class="fa-solid fa-calendar-xmark text-5xl mb-4"></i>
      <p class="text-xl font-medium">Aucune réservation.</p>
      <a href="<?= BASE_URL ?>/offres"
         class="mt-6 inline-block bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-2xl font-semibold transition">
        Explorer les offres
      </a>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">#</th>
            <th class="text-left p-4">Offre</th>
            <th class="text-left p-4">Restaurant</th>
            <th class="text-left p-4">Contact</th>
            <th class="text-left p-4">Qté</th>
            <th class="text-left p-4">Total</th>
            <th class="text-left p-4">À retirer le</th>
            <th class="text-left p-4">Statut</th>
            <th class="text-left p-4 rounded-r-xl">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($reservations as $r): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 text-slate-400">#<?= $r['reservation_id'] ?></td>
              <td class="p-4 font-medium"><?= htmlspecialchars($r['offre_titre']) ?></td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($r['restaurant'] ?? '') ?></td>
              <td class="p-4 text-slate-400"><?= htmlspecialchars($r['tel_restaurant'] ?? '-') ?></td>
              <td class="p-4"><?= $r['quantite'] ?></td>
              <td class="p-4 font-semibold text-emerald-600"><?= number_format($r['prix_total'], 2) ?> DT</td>
              <td class="p-4 text-slate-500"><?= date('d/m/Y', strtotime($r['date_retrait'] ?? 'now')) ?></td>
              <td class="p-4">
                <?php
                $statusMap = [
                  'CONFIRMEE' => ['bg-emerald-100 text-emerald-700', 'Confirmée'],
                  'RETIREE'   => ['bg-blue-100 text-blue-700', '✓ Retirée'],
                  'ANNULEE'   => ['bg-red-100 text-red-700', 'Annulée'],
                ];
                [$cls, $lbl] = $statusMap[$r['statut']] ?? ['bg-slate-100 text-slate-500', $r['statut']];
                ?>
                <span class="<?= $cls ?> px-3 py-1 rounded-full text-xs font-semibold"><?= $lbl ?></span>
              </td>
              <td class="p-4">
                <?php if ($r['statut'] === 'CONFIRMEE'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/reservation/<?= $r['reservation_id'] ?>/annuler"
                        onsubmit="return confirm('Annuler cette réservation ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit"
                            class="text-xs bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-xl transition">
                      Annuler
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
