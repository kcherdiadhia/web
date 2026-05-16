<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-purple-600 text-2xl">
    <i class="fa-solid fa-building-ngo"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Espace Association</h1>
    <p class="text-slate-500"><?= htmlspecialchars($association['nom_association'] ?? $_SESSION['user_nom'] ?? '') ?></p>
  </div>
</div>

<!-- Stats -->
<div class="grid md:grid-cols-4 gap-6 mb-10">
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Dons proposés</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['proposes'] ?? 0 ?></h2>
    <p class="text-xs text-slate-400 mt-1">en attente</p>
  </div>
  <div class="bg-emerald-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Acceptés</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['acceptes'] ?? 0 ?></h2>
  </div>
  <div class="bg-blue-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Récupérés</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['recuperes'] ?? 0 ?></h2>
  </div>
  <div class="bg-slate-900 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Produits reçus</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['total_qte'] ?? 0 ?></h2>
    <p class="opacity-60 text-xs mt-1">unités au total</p>
  </div>
</div>

<!-- Liste des dons -->
<div class="bg-white rounded-3xl shadow-xl p-8">
  <h2 class="text-xl font-bold mb-6">
    <i class="fa-solid fa-box-open text-purple-500 mr-2"></i>Dons reçus
  </h2>
  <?php if (empty($dons)): ?>
    <div class="text-center py-12 text-slate-400">
      <i class="fa-solid fa-gift text-4xl mb-3"></i>
      <p>Aucun don proposé pour le moment.</p>
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">Produit</th>
            <th class="text-left p-4">Restaurant</th>
            <th class="text-left p-4">Téléphone</th>
            <th class="text-left p-4">Catégorie</th>
            <th class="text-left p-4">Quantité</th>
            <th class="text-left p-4">Date</th>
            <th class="text-left p-4 rounded-r-xl">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($dons as $d): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 font-medium"><?= htmlspecialchars($d['produit_nom']) ?></td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($d['restaurant'] ?? '') ?></td>
              <td class="p-4 text-slate-400"><?= htmlspecialchars($d['tel_restaurant'] ?? '-') ?></td>
              <td class="p-4">
                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">
                  <?= htmlspecialchars($d['categorie'] ?? 'Divers') ?>
                </span>
              </td>
              <td class="p-4 font-semibold"><?= $d['quantite'] ?> unités</td>
              <td class="p-4 text-slate-500"><?= date('d/m/Y', strtotime($d['date_don'])) ?></td>
              <td class="p-4">
                <?php if ($d['statut'] === 'PROPOSE'): ?>
                  <div class="flex gap-2">
                    <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/accepter">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <button type="submit"
                              class="text-xs bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-1 rounded-xl transition font-semibold">
                        ✓ Accepter
                      </button>
                    </form>
                    <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/refuser">
                      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                      <button type="submit"
                              class="text-xs bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-xl transition">
                        ✗ Refuser
                      </button>
                    </form>
                  </div>
                <?php elseif ($d['statut'] === 'ACCEPTE'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/don/<?= $d['don_id'] ?>/recuperer">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit"
                            class="text-xs bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-xl transition font-semibold">
                      📦 Marquer récupéré
                    </button>
                  </form>
                <?php else: ?>
                  <?php
                  $map = ['RECUPERE' => 'bg-blue-100 text-blue-700', 'REFUSE' => 'bg-red-100 text-red-700'];
                  $cls = $map[$d['statut']] ?? 'bg-slate-100 text-slate-500';
                  ?>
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
