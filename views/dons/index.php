<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-purple-600 text-2xl">
    <i class="fa-solid fa-hand-holding-heart"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Mes Dons Reçus</h1>
    <p class="text-slate-500"><?= count($dons ?? []) ?> don(s) au total</p>
  </div>
</div>

<div class="bg-white rounded-3xl shadow-xl p-8">
  <?php if (empty($dons)): ?>
    <div class="text-center py-16 text-slate-400">
      <i class="fa-solid fa-gift text-5xl mb-4"></i>
      <p class="text-xl font-medium">Aucun don reçu pour l'instant.</p>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">Produit</th>
            <th class="text-left p-4">Catégorie</th>
            <th class="text-left p-4">Restaurant</th>
            <th class="text-left p-4">Quantité</th>
            <th class="text-left p-4">Date</th>
            <th class="text-left p-4">Notes</th>
            <th class="text-left p-4 rounded-r-xl">Statut / Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($dons as $d): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 font-medium"><?= htmlspecialchars($d['produit_nom']) ?></td>
              <td class="p-4">
                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">
                  <?= htmlspecialchars($d['categorie'] ?? 'Divers') ?>
                </span>
              </td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($d['restaurant'] ?? '') ?></td>
              <td class="p-4 font-semibold"><?= $d['quantite'] ?></td>
              <td class="p-4 text-slate-400"><?= date('d/m/Y', strtotime($d['date_don'])) ?></td>
              <td class="p-4 text-slate-400 text-xs"><?= htmlspecialchars($d['notes'] ?? '') ?></td>
              <td class="p-4">
                <?php if ($d['statut'] === 'PROPOSE'): ?>
                  <div class="flex gap-2">
                    <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/accepter">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <button class="text-xs bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-1 rounded-xl transition font-semibold">
                        ✓ Accepter
                      </button>
                    </form>
                    <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/refuser">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <button class="text-xs bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-xl transition">
                        ✗ Refuser
                      </button>
                    </form>
                  </div>
                <?php elseif ($d['statut'] === 'ACCEPTE'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/recuperer">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-xl transition font-semibold">
                      📦 Récupéré
                    </button>
                  </form>
                <?php else: ?>
                  <?php $cls = $d['statut'] === 'RECUPERE' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700'; ?>
                  <span class="<?= $cls ?> px-3 py-1 rounded-full text-xs font-semibold">
                    <?= htmlspecialchars($d['statut']) ?>
                  </span>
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
