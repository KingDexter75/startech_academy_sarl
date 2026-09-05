<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include_once "includes/head.php"; ?>
    <script src="<?= PATH ?>assets/js/dashboard.js?v=3" defer></script>
</head>
<body class="min-h-screen bg-[#e8ecf1]">

  <?php include_once "includes/sidebar.php"; ?>
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

  <div class="lg:pl-72 min-h-screen flex flex-col">
      <?php include_once "includes/header-dashboard.php"; ?>

    <main class="flex-grow px-6 py-10">
      <?php if (flash_has('error')): ?>
        <div class="flash-msg mb-6 p-4 neu-card bg-red-50 border-red-200 animate-fade-up">
          <div class="flex items-center gap-3 text-red-700">
            <iconify-icon icon="lucide:alert-circle" class="text-xl"></iconify-icon>
            <span class="font-semibold"><?= flash_get('error') ?></span>
          </div>
        </div>
      <?php endif; ?>
      <?php if (flash_has('success')): ?>
        <div class="flash-msg mb-6 p-4 neu-card bg-emerald-50 border-emerald-200 animate-fade-up">
          <div class="flex items-center gap-3 text-emerald-700">
            <iconify-icon icon="lucide:check-circle" class="text-xl"></iconify-icon>
            <span class="font-semibold"><?= flash_get('success') ?></span>
          </div>
        </div>
      <?php endif; ?>

      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold">Membres de l'équipe</h2>
        <button onclick="openAddModal()" class="neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter</button>
      </div>

      <div class="grid sm:grid-cols-2 gap-4 w-full">
        <?php if (empty($equipes)): ?>
          <div class="neu-card p-8 text-center text-slate-500 sm:col-span-2">
            <iconify-icon icon="lucide:users" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p>Aucun membre pour le moment.</p>
            <button onclick="openAddModal()" class="mt-4 neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 mx-auto hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter le premier</button>
          </div>
        <?php else: ?>
          <?php foreach ($equipes as $m): ?>
            <div class="neu-card p-6 text-center">
              <div class="w-20 h-20 mx-auto rounded-full neu-inset overflow-hidden mb-4">
                <?php if (!empty($m['image'])): ?>
                  <img src="<?= PATH . $m['image'] ?>" alt="<?= str_secur($m['name']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-slate-400"><iconify-icon icon="lucide:user" class="text-3xl"></iconify-icon></div>
                <?php endif; ?>
              </div>
              <h3 class="font-bold text-slate-800"><?= str_secur($m['name']) ?></h3>
              <p class="text-[11px] text-indigo-600 font-bold uppercase tracking-widest mt-1"><?= str_secur($m['role'] ?? 'Membre') ?></p>
              <?php if (!empty($m['bio'])): ?>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed line-clamp-2"><?= str_secur($m['bio']) ?></p>
              <?php endif; ?>
              <div class="flex justify-center gap-2 mt-4">
                <a href="<?= PATH ?>?page=dashboard-equipe&edit=<?= $m['id'] ?>" class="neu-button px-3 py-2 text-sm font-bold text-indigo-600" title="Modifier"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
              </div>
              <form method="POST" action="<?= PATH ?>?page=dashboard-equipe" onsubmit="return confirm('Supprimer ce membre de l\'équipe ?');" class="mt-2">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <?= csrf_field() ?>
                <button type="submit" class="neu-button px-3 py-2 w-full text-sm font-bold text-red-600" title="Supprimer">Supprimer</button>
              </form>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- ===== MODALE AJOUT / MODIFICATION ===== -->
      <div id="equipe-modal" class="fixed inset-0 z-50 <?= isset($editItem) ? 'flex' : 'hidden items-center justify-center' ?> p-4">
        <div class="absolute inset-0 bg-black/50" onclick="dashCloseModal('equipe-modal')"></div>
        <div class="relative w-full max-w-lg neu-card p-8 max-h-[90vh] overflow-y-auto">
          <button onclick="dashCloseModal('equipe-modal')" class="absolute top-5 right-5 neu-button px-3 py-2 text-slate-500" aria-label="Fermer"><iconify-icon icon="lucide:x"></iconify-icon></button>
          <h2 class="text-xl font-bold mb-6" id="form-title"><?= isset($editItem) ? 'Modifier le membre' : 'Ajouter un membre' ?></h2>
          <form method="POST" action="<?= PATH ?>?page=dashboard-equipe" id="equipe-form" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="equipe-id" value="<?= isset($editItem) ? $editItem['id'] : '' ?>">
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Photo</label>
              <div class="flex items-center gap-4">
                <div id="equipe-preview" class="w-20 h-20 flex-shrink-0 neu-inset rounded-full overflow-hidden flex items-center justify-center bg-slate-200">
                  <?php if (!empty($editItem['image'])): ?>
                    <img src="<?= PATH . $editItem['image'] ?>" alt="Aperçu" class="w-full h-full object-cover">
                  <?php else: ?>
                    <iconify-icon icon="lucide:user" class="text-3xl text-slate-400"></iconify-icon>
                  <?php endif; ?>
                </div>
                <label class="flex items-center justify-center gap-2 neu-button px-4 py-3 text-sm font-bold text-indigo-600 cursor-pointer">
                  <iconify-icon icon="lucide:upload"></iconify-icon> Choisir une photo
                  <input type="file" name="image" id="equipe-image" accept="image/*" class="hidden">
                </label>
              </div>
              <p class="text-xs text-slate-400">JPG, PNG ou WebP — max 2 Mo.</p>
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Nom complet *</label>
              <input type="text" name="name" id="equipe-name" required value="<?= str_secur($editItem['name'] ?? '') ?>" placeholder="Ex : Marie Nguimbi" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Fonction / Rôle</label>
              <input type="text" name="role" id="equipe-role" value="<?= str_secur($editItem['role'] ?? '') ?>" placeholder="Ex : Directrice Commerciale" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="grid grid-cols-2 gap-4 mb-5">
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Numéro WhatsApp</label>
                <input type="text" name="whatsapp" id="equipe-whatsapp" value="<?= str_secur($editItem['whatsapp'] ?? '') ?>" placeholder="+237 6XX XX XX XX" class="input w-full h-14 rounded-2xl p-4">
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Téléphone</label>
                <input type="text" name="phone" id="equipe-phone" value="<?= str_secur($editItem['phone'] ?? '') ?>" placeholder="+237 6XX XX XX XX" class="input w-full h-14 rounded-2xl p-4">
              </div>
            </div>
            <div class="space-y-2 mb-6">
              <label class="block text-sm font-bold text-slate-700">Bio (courte présentation)</label>
              <textarea name="bio" id="equipe-bio" rows="3" placeholder="Quelques mots sur le membre..." class="textarea w-full rounded-2xl p-4"><?= str_secur($editItem['bio'] ?? '') ?></textarea>
            </div>
            <div class="flex gap-3">
              <button type="submit" class="neu-button flex-1 py-4 bg-indigo-600 text-white font-bold rounded-2xl flex items-center justify-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:save"></iconify-icon> <span><?= isset($editItem) ? 'Enregistrer les modifications' : 'Ajouter le membre' ?></span></button>
              <a href="<?= PATH ?>?page=dashboard-equipe" class="neu-button px-5 py-4 font-bold text-slate-600">Annuler</a>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    function openAddModal() {
      document.getElementById('equipe-id').value = '';
      document.getElementById('equipe-name').value = '';
      document.getElementById('equipe-role').value = '';
      document.getElementById('equipe-whatsapp').value = '';
      document.getElementById('equipe-phone').value = '';
      document.getElementById('equipe-bio').value = '';
      document.getElementById('equipe-image').value = '';
      document.getElementById('form-title').textContent = 'Ajouter un membre';
      setPreview('');
      dashOpenModal('equipe-modal');
    }
    function setPreview(src) {
      var box = document.getElementById('equipe-preview');
      box.innerHTML = src
        ? '<img src="' + src + '" alt="Aperçu" class="w-full h-full object-cover">'
        : '<iconify-icon icon="lucide:user" class="text-3xl text-slate-400"></iconify-icon>';
    }
    document.getElementById('equipe-image').addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) { dashToast('Fichier trop volumineux (max 2 Mo).', 'error'); return; }
      var reader = new FileReader();
      reader.onload = function (e) {
        document.getElementById('equipe-preview').innerHTML =
          '<img src="' + e.target.result + '" alt="Aperçu" class="w-full h-full object-cover">';
      };
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>