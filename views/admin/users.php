<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="flex items-center justify-between mb-8">
  <div class="flex items-center gap-5">
    <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-emerald-400 text-2xl">
      <i class="fa-solid fa-users"></i>
    </div>
    <div>
      <h1 class="text-3xl font-bold">Gestion des Utilisateurs</h1>
      <p class="text-slate-500"><?= $total ?? 0 ?> utilisateur(s) au total</p>
    </div>
  </div>
  <a href="<?= BASE_URL ?>/admin" class="text-slate-500 hover:text-slate-700 text-sm flex items-center gap-1">
    <i class="fa-solid fa-arrow-left"></i> Retour au dashboard
  </a>
</div>

<!-- Filtres rôle -->
<div class="flex gap-3 mb-6 flex-wrap">
  <?php
  $roles = ['' => 'Tous', 'CLIENT' => 'Clients', 'RESTAURANT' => 'Restaurants', 'ASSOCIATION' => 'Associations', 'ADMIN' => 'Admins'];
  foreach ($roles as $val => $label):
    $currentRole = $_GET['role'] ?? '';
    $active = ($currentRole === $val);
  ?>
    <a href="<?= BASE_URL ?>/admin/users<?= $val ? '?role=' . $val : '' ?>"
       class="px-4 py-2 rounded-xl text-sm font-medium transition <?= $active ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 hover:bg-slate-100 shadow' ?>">
      <?= $label ?>
    </a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-3xl shadow-xl p-8">
  <?php if (empty($users)): ?>
    <p class="text-slate-400 text-center py-8">Aucun utilisateur trouvé.</p>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="bg-slate-50 text-slate-600">
            <th class="text-left p-4 rounded-l-xl">Nom</th>
            <th class="text-left p-4">Email</th>
            <th class="text-left p-4">Rôle</th>
            <th class="text-left p-4">Ville</th>
            <th class="text-left p-4">Inscrit le</th>
            <th class="text-left p-4">Statut</th>
            <th class="text-left p-4 rounded-r-xl">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($users as $u): ?>
            <tr class="hover:bg-slate-50 transition <?= !$u['is_active'] ? 'opacity-50' : '' ?>">
              <td class="p-4 font-medium">
                <?= htmlspecialchars(trim($u['nom'] . ' ' . $u['prenom'])) ?>
              </td>
              <td class="p-4 text-slate-500"><?= htmlspecialchars($u['email']) ?></td>
              <td class="p-4">
                <?php
                $roleColors = [
                  'CLIENT'      => 'bg-emerald-100 text-emerald-700',
                  'RESTAURANT'  => 'bg-orange-100 text-orange-700',
                  'ASSOCIATION' => 'bg-purple-100 text-purple-700',
                  'ADMIN'       => 'bg-red-100 text-red-700',
                ];
                $cls = $roleColors[$u['role']] ?? 'bg-slate-100 text-slate-600';
                ?>
                <span class="<?= $cls ?> px-3 py-1 rounded-full text-xs font-semibold">
                  <?= $u['role'] ?>
                </span>
              </td>
              <td class="p-4 text-slate-400"><?= htmlspecialchars($u['ville'] ?? '-') ?></td>
              <td class="p-4 text-slate-400"><?= date('d/m/Y', strtotime($u['date_creation'])) ?></td>
              <td class="p-4">
                <span class="<?= $u['is_active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' ?> px-3 py-1 rounded-full text-xs font-semibold">
                  <?= $u['is_active'] ? 'Actif' : 'Suspendu' ?>
                </span>
              </td>
              <td class="p-4">
                <?php if ($u['role'] !== 'ADMIN'): ?>
                  <form method="POST" action="<?= BASE_URL ?>/admin/user/<?= $u['user_id'] ?>/toggle"
                        onsubmit="return confirm('<?= $u['is_active'] ? 'Suspendre' : 'Réactiver' ?> cet utilisateur ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <button type="submit"
                            class="text-xs <?= $u['is_active'] ? 'bg-red-100 hover:bg-red-200 text-red-700' : 'bg-emerald-100 hover:bg-emerald-200 text-emerald-700' ?> px-3 py-1 rounded-xl transition">
                      <?= $u['is_active'] ? 'Suspendre' : 'Réactiver' ?>
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php
    $perPage = 20;
    $currentPage = (int)($_GET['page'] ?? 1);
    $totalPages  = (int)ceil(($total ?? 0) / $perPage);
    $roleParam   = !empty($_GET['role']) ? '&role=' . urlencode($_GET['role']) : '';
    if ($totalPages > 1):
    ?>
      <div class="flex justify-center gap-2 mt-6">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="<?= BASE_URL ?>/admin/users?page=<?= $p . $roleParam ?>"
             class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-medium transition
                    <?= $p === $currentPage ? 'bg-slate-900 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-600' ?>">
            <?= $p ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
