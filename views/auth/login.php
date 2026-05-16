<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-md mx-auto">
  <div class="bg-white rounded-[32px] shadow-xl p-10">

    <div class="text-center mb-8">
      <div class="w-16 h-16 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-600 text-2xl mx-auto mb-4">
        <i class="fa-solid fa-leaf"></i>
      </div>
      <h1 class="text-3xl font-bold">Connexion</h1>
      <p class="text-slate-500 mt-2">Bon retour sur CoolTime !</p>
    </div>

    <?php if (!empty($_SESSION['errors'])): ?>
      <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-4">
        <?php foreach ($_SESSION['errors'] as $e): unset($_SESSION['errors']); ?>
          <p class="text-red-700 text-sm flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <?= htmlspecialchars($e) ?>
          </p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">

      <div class="mb-5">
        <label class="block mb-2 font-medium text-sm text-slate-700">
          <i class="fa-solid fa-envelope mr-1 text-emerald-500"></i>Adresse email
        </label>
        <input type="email" name="email" required autocomplete="email"
               value="<?= htmlspecialchars($_SESSION['form_data']['email'] ?? '') ?>"
               class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition"
               placeholder="vous@exemple.com">
      </div>

      <div class="mb-8">
        <label class="block mb-2 font-medium text-sm text-slate-700">
          <i class="fa-solid fa-lock mr-1 text-emerald-500"></i>Mot de passe
        </label>
        <input type="password" name="password" required autocomplete="current-password"
               class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition"
               placeholder="••••••••">
      </div>

      <button type="submit"
              class="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-4 rounded-2xl font-semibold transition hover:scale-[1.02] shadow-lg shadow-emerald-200">
        <i class="fa-solid fa-right-to-bracket mr-2"></i>Se connecter
      </button>
    </form>

    <p class="text-center text-slate-500 mt-6 text-sm">
      Pas encore de compte ?
      <a href="<?= BASE_URL ?>/register" class="text-emerald-600 hover:underline font-medium">S'inscrire</a>
    </p>

  </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
