<?php require_once ROOT_PATH . '/views/layout/header.php'; ?>

<div class="max-w-2xl mx-auto">

  <!-- En-tête -->
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">
      <i class="fa-solid fa-user-circle text-emerald-500 mr-2"></i>Mon Profil
    </h1>
    <p class="text-slate-500 mt-1">Modifiez vos informations personnelles</p>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       FORMULAIRE : MODIFICATION DU PROFIL
  ══════════════════════════════════════════════════════════ -->
  <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-8">

    <h2 class="text-xl font-semibold text-slate-700 mb-6">
      <i class="fa-solid fa-pen-to-square text-emerald-400 mr-2"></i>Informations personnelles
    </h2>

    <form action="<?= BASE_URL ?>/profil/modifier" method="POST" class="space-y-5">

      <!-- Token CSRF (sécurité anti-falsification) -->
      <input type="hidden" name="csrf_token" value="<?= AuthController::generateCsrf() ?>">

      <!-- Nom et Prénom -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Nom <span class="text-red-500">*</span></label>
          <input
            type="text"
            name="nom"
            value="<?= htmlspecialchars($user['nom'] ?? '') ?>"
            required
            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Prénom</label>
          <input
            type="text"
            name="prenom"
            value="<?= htmlspecialchars($user['prenom'] ?? '') ?>"
            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
          >
        </div>
      </div>

      <!-- Email (lecture seule) -->
      <div>
        <label class="block text-sm font-medium text-slate-600 mb-1">Email</label>
        <input
          type="email"
          value="<?= htmlspecialchars($user['email'] ?? '') ?>"
          disabled
          class="w-full border border-slate-200 bg-slate-50 rounded-xl px-4 py-2.5 text-sm text-slate-400 cursor-not-allowed"
        >
        <p class="text-xs text-slate-400 mt-1">L'email ne peut pas être modifié.</p>
      </div>

      <!-- Téléphone -->
      <div>
        <label class="block text-sm font-medium text-slate-600 mb-1">Téléphone</label>
        <input
          type="tel"
          name="telephone"
          value="<?= htmlspecialchars($user['telephone'] ?? '') ?>"
          placeholder="+216 XX XXX XXX"
          class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
        >
      </div>

      <!-- Adresse -->
      <div>
        <label class="block text-sm font-medium text-slate-600 mb-1">Adresse</label>
        <input
          type="text"
          name="adresse"
          value="<?= htmlspecialchars($user['adresse'] ?? '') ?>"
          placeholder="Rue, numéro..."
          class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
        >
      </div>

      <!-- Ville et Code Postal -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Ville</label>
          <input
            type="text"
            name="ville"
            value="<?= htmlspecialchars($user['ville'] ?? '') ?>"
            placeholder="Tunis, Sfax..."
            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
          >
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-600 mb-1">Code postal</label>
          <input
            type="text"
            name="code_postal"
            value="<?= htmlspecialchars($user['code_postal'] ?? '') ?>"
            placeholder="1000"
            class="w-full border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-400"
          >
        </div>
      </div>

      <!-- Bouton de sauvegarde -->
      <div class="pt-2">
        <button
          type="submit"
          class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 rounded-xl transition">
          <i class="fa-solid fa-floppy-disk mr-2"></i>Enregistrer les modifications
        </button>
      </div>

    </form>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       ZONE DANGER : SUPPRESSION DU COMPTE
  ══════════════════════════════════════════════════════════ -->
  <div class="bg-white rounded-2xl shadow-sm border border-red-200 p-8">

    <h2 class="text-xl font-semibold text-red-600 mb-2">
      <i class="fa-solid fa-triangle-exclamation mr-2"></i>Zone de danger
    </h2>
    <p class="text-slate-500 text-sm mb-6">
      La suppression de votre compte est <strong>irréversible</strong>.
      Toutes vos données (réservations, dons, offres) seront définitivement supprimées.
    </p>

    <!-- Bouton qui affiche le formulaire de confirmation -->
    <button
      onclick="document.getElementById('form-suppression').classList.toggle('hidden')"
      class="bg-red-50 hover:bg-red-100 text-red-600 border border-red-300 font-semibold px-6 py-2.5 rounded-xl transition text-sm">
      <i class="fa-solid fa-trash mr-2"></i>Supprimer mon compte
    </button>

    <!-- Formulaire de confirmation (caché par défaut) -->
    <form
      id="form-suppression"
      action="<?= BASE_URL ?>/profil/supprimer"
      method="POST"
      class="hidden mt-6 bg-red-50 border border-red-200 rounded-xl p-6 space-y-4"
      onsubmit="return confirm('Êtes-vous sûr ? Cette action est irréversible !')">

      <!-- Token CSRF -->
      <input type="hidden" name="csrf_token" value="<?= AuthController::generateCsrf() ?>">

      <p class="text-sm text-red-700 font-medium">
        Confirmez votre mot de passe pour supprimer définitivement votre compte :
      </p>

      <input
        type="password"
        name="password_confirm"
        required
        placeholder="Votre mot de passe actuel"
        class="w-full border border-red-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400"
      >

      <div class="flex gap-3">
        <button
          type="submit"
          class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl transition text-sm">
          <i class="fa-solid fa-trash mr-1"></i>Confirmer la suppression
        </button>
        <button
          type="button"
          onclick="document.getElementById('form-suppression').classList.add('hidden')"
          class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-2.5 rounded-xl transition text-sm">
          Annuler
        </button>
      </div>

    </form>
  </div>

</div>

<?php require_once ROOT_PATH . '/views/layout/footer.php'; ?>
