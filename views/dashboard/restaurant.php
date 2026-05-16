<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center gap-5 mb-8">
  <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl">
    <i class="fa-solid fa-utensils"></i>
  </div>
  <div>
    <h1 class="text-3xl font-bold">Espace Restaurant</h1>
    <p class="text-slate-500"><?= htmlspecialchars($restaurant['nom_commercial'] ?? $_SESSION['user_nom'] ?? '') ?></p>
  </div>
</div>

<!-- Stats -->
<div class="grid md:grid-cols-4 gap-6 mb-10">
  <div class="bg-white rounded-3xl shadow p-6">
    <p class="text-slate-500 text-sm">Offres actives</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['nb_offres'] ?? 0 ?></h2>
  </div>
  <div class="bg-emerald-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Réservations</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['nb_reservations'] ?? 0 ?></h2>
  </div>
  <div class="bg-purple-500 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Dons proposés</p>
    <h2 class="text-4xl font-bold mt-2"><?= $stats['nb_dons'] ?? 0 ?></h2>
  </div>
  <div class="bg-slate-900 text-white rounded-3xl p-6">
    <p class="opacity-80 text-sm">Chiffre d'affaires</p>
    <h2 class="text-2xl font-bold mt-2"><?= number_format($stats['chiffre_affaire'] ?? 0, 2) ?> DT</h2>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-8">

  <!-- Ajouter un produit -->
  <div class="bg-white rounded-3xl shadow-xl p-8">
    <h2 class="text-xl font-bold mb-6"><i class="fa-solid fa-plus text-emerald-500 mr-2"></i>Ajouter un produit</h2>
    <form method="POST" action="<?= BASE_URL ?>/produit/ajouter">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
      <div class="space-y-4">
        <input type="text" name="nom" required placeholder="Nom du produit *"
               class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <div class="grid grid-cols-2 gap-3">
          <input type="number" name="prix_normal" required placeholder="Prix normal (DT) *" min="0.01" step="0.01"
                 class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
          <input type="number" name="quantite_stock" placeholder="Quantité stock" min="0" value="1"
                 class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </div>
        <select name="categorie"
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
          <option value="">Catégorie...</option>
          <?php foreach (['Plats cuisinés','Pâtisserie','Fruits & Légumes','Boissons','Épicerie','Autre'] as $c): ?>
            <option value="<?= $c ?>"><?= $c ?></option>
          <?php endforeach; ?>
        </select>
        <input type="date" name="date_expiration" placeholder="Date d'expiration"
               min="<?= date('Y-m-d') ?>"
               class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <textarea name="description" placeholder="Description (optionnel)" rows="2"
                  class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-none"></textarea>
        <button type="submit"
                class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl font-semibold transition">
          <i class="fa-solid fa-plus mr-2"></i>Ajouter le produit
        </button>
      </div>
    </form>
  </div>

  <!-- Créer une offre -->
  <div class="bg-white rounded-3xl shadow-xl p-8">
    <h2 class="text-xl font-bold mb-6"><i class="fa-solid fa-tags text-emerald-500 mr-2"></i>Créer une offre</h2>
    <?php if (empty($produits)): ?>
      <p class="text-slate-400 text-center py-8">Ajoutez d'abord un produit pour créer une offre.</p>
    <?php else: ?>
      <form method="POST" action="<?= BASE_URL ?>/offre/creer">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        <div class="space-y-4">
          <select name="produit_id" required
                  class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
            <option value="">Choisir un produit *</option>
            <?php foreach ($produits as $p): ?>
              <?php if ($p['is_disponible'] && $p['quantite_stock'] > 0): ?>
                <option value="<?= $p['produit_id'] ?>">
                  <?= htmlspecialchars($p['nom']) ?> (stock: <?= $p['quantite_stock'] ?>, prix: <?= $p['prix_normal'] ?> DT)
                </option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
          <input type="text" name="titre" required placeholder="Titre de l'offre *"
                 class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
          <div class="grid grid-cols-2 gap-3">
            <input type="number" name="prix_reduit" required placeholder="Prix réduit (DT) *" min="0.01" step="0.01"
                   class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <input type="number" name="quantite_limite" placeholder="Quantité limite" min="1" value="5"
                   class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
          </div>
          <input type="datetime-local" name="date_fin" required
                 min="<?= date('Y-m-d\TH:i') ?>"
                 class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
          <textarea name="description" placeholder="Description de l'offre" rows="2"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 resize-none"></textarea>
          <button type="submit"
                  class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl font-semibold transition">
            <i class="fa-solid fa-tags mr-2"></i>Publier l'offre
          </button>
        </div>
      </form>
    <?php endif; ?>
  </div>
</div>

<!-- Produits qui expirent bientôt -->
<?php if (!empty($produitsExpire)): ?>
<div class="bg-orange-50 border border-orange-200 rounded-3xl p-6 mt-8">
  <h2 class="text-lg font-bold text-orange-700 mb-4">
    <i class="fa-solid fa-triangle-exclamation mr-2"></i>Produits expirant dans 48h
  </h2>
  <div class="grid md:grid-cols-3 gap-4">
    <?php foreach ($produitsExpire as $p): ?>
      <div class="bg-white rounded-2xl p-4 flex justify-between items-center">
        <div>
          <p class="font-semibold text-sm"><?= htmlspecialchars($p['nom']) ?></p>
          <p class="text-xs text-orange-600 mt-1">
            Expire dans <?= $p['heures_restantes'] ?>h — stock: <?= $p['quantite_stock'] ?>
          </p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Mes offres -->
<div class="bg-white rounded-3xl shadow-xl p-8 mt-8">
  <h2 class="text-xl font-bold mb-6"><i class="fa-solid fa-list text-emerald-500 mr-2"></i>Mes offres</h2>
  <?php if (empty($offres)): ?>
    <p class="text-slate-400 text-center py-8">Aucune offre créée pour le moment.</p>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">Titre</th>
            <th class="text-left p-4">Produit</th>
            <th class="text-left p-4">Prix réduit</th>
            <th class="text-left p-4">Restants</th>
            <th class="text-left p-4">Fin</th>
            <th class="text-left p-4 rounded-r-xl">Statut / Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($offres as $o): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="p-4 font-medium"><?= htmlspecialchars($o['titre']) ?></td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($o['produit_nom'] ?? '') ?></td>
              <td class="p-4 font-semibold text-emerald-600"><?= number_format($o['prix_reduit'], 2) ?> DT</td>
              <td class="p-4"><?= $o['quantite_restante'] ?>/<?= $o['quantite_limite'] ?></td>
              <td class="p-4 text-slate-500"><?= date('d/m/Y H:i', strtotime($o['date_fin'])) ?></td>
              <td class="p-4">
                <?php if ($o['statut'] === 'ACTIVE'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/offre/<?= $o['offre_id'] ?>/annuler"
                        onsubmit="return confirm('Annuler cette offre ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit"
                            class="text-xs bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-xl transition">
                      Annuler
                    </button>
                  </form>
                <?php else: ?>
                  <span class="text-xs bg-slate-100 text-slate-500 px-3 py-1 rounded-full">
                    <?= htmlspecialchars($o['statut']) ?>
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

<!-- Réservations en attente de retrait -->
<?php if (!empty($reservationsAttente)): ?>
<div class="bg-white rounded-3xl shadow-xl p-8 mt-8">
  <h2 class="text-xl font-bold mb-6">
    <i class="fa-solid fa-clock text-yellow-500 mr-2"></i>Réservations à confirmer
    <span class="ml-2 text-sm bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
      <?= count($reservationsAttente) ?>
    </span>
  </h2>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead>
        <tr class="bg-slate-50 text-slate-600">
          <th class="text-left p-4 rounded-l-xl">Client</th>
          <th class="text-left p-4">Téléphone</th>
          <th class="text-left p-4">Offre</th>
          <th class="text-left p-4">Qté</th>
          <th class="text-left p-4">Total</th>
          <th class="text-left p-4 rounded-r-xl">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($reservationsAttente as $r): ?>
          <tr class="hover:bg-slate-50 transition">
            <td class="p-4 font-medium"><?= htmlspecialchars($r['client_nom']) ?></td>
            <td class="p-4 text-slate-500"><?= htmlspecialchars($r['telephone'] ?? '-') ?></td>
            <td class="p-4"><?= htmlspecialchars($r['offre_titre']) ?></td>
            <td class="p-4"><?= $r['quantite'] ?></td>
            <td class="p-4 font-semibold text-emerald-600"><?= number_format($r['prix_total'], 2) ?> DT</td>
            <td class="p-4">
              <form method="POST" action="<?= BASE_URL ?>/reservation/<?= $r['reservation_id'] ?>/retrait">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                <button type="submit"
                        class="text-xs bg-emerald-100 hover:bg-emerald-200 text-emerald-700 px-3 py-1 rounded-xl transition font-semibold">
                  ✓ Confirmer retrait
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<!-- Proposer un don -->
<?php if (!empty($produits) && !empty($associations)): ?>
<div class="bg-white rounded-3xl shadow-xl p-8 mt-8">
  <h2 class="text-xl font-bold mb-6">
    <i class="fa-solid fa-hand-holding-heart text-purple-500 mr-2"></i>Proposer un don à une association
  </h2>
  <form method="POST" action="<?= BASE_URL ?>/don/proposer" class="grid md:grid-cols-2 gap-4">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
    <select name="produit_id" required
            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
      <option value="">Choisir un produit *</option>
      <?php foreach ($produits as $p): ?>
        <?php if ($p['is_disponible'] && $p['quantite_stock'] > 0): ?>
          <option value="<?= $p['produit_id'] ?>"><?= htmlspecialchars($p['nom']) ?> (<?= $p['quantite_stock'] ?> en stock)</option>
        <?php endif; ?>
      <?php endforeach; ?>
    </select>
    <select name="association_id" required
            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
      <option value="">Choisir une association *</option>
      <?php foreach ($associations as $a): ?>
        <option value="<?= $a['association_id'] ?>"><?= htmlspecialchars($a['nom_association']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="number" name="quantite" required placeholder="Quantité *" min="1"
           class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <input type="text" name="notes" placeholder="Notes (optionnel)"
           class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    <button type="submit"
            class="md:col-span-2 bg-purple-500 hover:bg-purple-600 text-white py-3 rounded-xl font-semibold transition">
      <i class="fa-solid fa-paper-plane mr-2"></i>Proposer le don
    </button>
  </form>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
