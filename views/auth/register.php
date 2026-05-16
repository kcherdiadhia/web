<?php
$formData = $_SESSION['form_data'] ?? [];
$errors   = $_SESSION['errors']   ?? [];
unset($_SESSION['form_data'], $_SESSION['errors']);
include __DIR__ . '/../layout/header.php';
?>

<div class="max-w-lg mx-auto">
  <div class="bg-white rounded-[32px] shadow-xl p-10">

    <div class="text-center mb-8">
      <div class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl mx-auto mb-4">
        <i class="fa-solid fa-user-plus"></i>
      </div>
      <h1 class="text-3xl font-bold">Créer un compte</h1>
      <p class="text-slate-500 mt-2">Rejoignez la communauté CoolTime</p>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4 space-y-1">
        <?php foreach ($errors as $e): ?>
          <p class="text-red-700 text-sm flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?= htmlspecialchars($e) ?>
          </p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/register">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

      <!-- Rôle -->
      <div class="mb-5">
        <label class="block mb-2 font-medium text-sm text-slate-700">
          <i class="fa-solid fa-id-badge mr-1 text-emerald-500"></i>Je suis un(e)
        </label>
        <select name="role" required
                class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition bg-white">
          <option value="">-- Choisir un rôle --</option>
          <option value="CLIENT"      <?= ($formData['role'] ?? '') === 'CLIENT'      ? 'selected' : '' ?>>Client</option>
          <option value="RESTAURANT"  <?= ($formData['role'] ?? '') === 'RESTAURANT'  ? 'selected' : '' ?>>Restaurant</option>
          <option value="ASSOCIATION" <?= ($formData['role'] ?? '') === 'ASSOCIATION' ? 'selected' : '' ?>>Association</option>
        </select>
      </div>

      <div class="grid grid-cols-2 gap-4 mb-5">
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">Nom</label>
          <input type="text" name="nom" required autocomplete="family-name"
                 value="<?= htmlspecialchars($formData['nom'] ?? '') ?>"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="Dupont">
        </div>
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">Prénom</label>
          <input type="text" name="prenom" autocomplete="given-name"
                 value="<?= htmlspecialchars($formData['prenom'] ?? '') ?>"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="Jean">
        </div>
      </div>

      <div class="mb-5">
        <label class="block mb-2 font-medium text-sm text-slate-700">
          <i class="fa-solid fa-envelope mr-1 text-emerald-500"></i>Email
        </label>
        <input type="email" name="email" required autocomplete="email"
               value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
               class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
               placeholder="vous@exemple.com">
      </div>

      <div class="grid grid-cols-2 gap-4 mb-5">
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">
            <i class="fa-solid fa-lock mr-1 text-emerald-500"></i>Mot de passe
          </label>
          <input type="password" name="password" required autocomplete="new-password"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="Min. 8 caractères">
        </div>
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">Confirmer</label>
          <input type="password" name="confirm_password" required autocomplete="new-password"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="Répéter le mot de passe">
        </div>
      </div>

      <div class="mb-5">
        <label class="block mb-2 font-medium text-sm text-slate-700">Téléphone (optionnel)</label>
        <input type="tel" name="telephone"
               class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
               placeholder="+216 XX XXX XXX">
      </div>

      <div class="grid grid-cols-2 gap-4 mb-8">
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">Ville (optionnel)</label>
          <input type="text" name="ville"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="Tunis">
        </div>
        <div>
          <label class="block mb-2 font-medium text-sm text-slate-700">Code postal</label>
          <input type="text" name="code_postal"
                 class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition"
                 placeholder="1000">
        </div>
      </div>

      <button type="submit"
              class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-4 rounded-2xl font-semibold transition hover:scale-[1.02] shadow-lg shadow-emerald-200">
        <i class="fa-solid fa-user-plus mr-2"></i>Créer mon compte
      </button>
    </form>

    <p class="text-center text-slate-500 mt-6 text-sm">
      Déjà inscrit ?
      <a href="<?= BASE_URL ?>/login" class="text-emerald-600 hover:underline font-medium">Se connecter</a>
    </p>

  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
