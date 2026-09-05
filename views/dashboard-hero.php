<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include_once "includes/head.php"; ?>
    <script src="<?= PATH ?>assets/js/dashboard.js?v=3" defer></script>
</head>
<body class="min-h-screen bg-[#e8ecf1]">

  <!-- ===== SIDEBAR ===== -->
  <?php include_once "includes/sidebar.php"; ?>
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

  <div class="lg:pl-72 min-h-screen flex flex-col">
      <!-- ===== TOPBAR ===== -->
      <?php include_once "includes/header-dashboard.php"; ?>

    <main class="flex-grow px-6 py-10">
      <!-- FLASH MESSAGES -->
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
        <h2 class="text-xl font-bold">Images Hero</h2>
        <button onclick="openAddModal()" class="neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter</button>
      </div>

      <div id="hero-list" class="space-y-4 w-full">
        <?php if (empty($heroes)): ?>
          <div class="neu-card p-8 text-center text-slate-500">
            <iconify-icon icon="lucide:image" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p>Aucune image pour le moment.</p>
            <button onclick="openAddModal()" class="mt-4 neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 mx-auto hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter la première</button>
          </div>
        <?php else: ?>
          <?php foreach ($heroes as $hero): ?>
            <div class="neu-card p-4 flex items-center gap-5">
              <div class="w-24 h-24 flex-shrink-0 neu-inset rounded-2xl overflow-hidden">
                <?php if (!empty($hero['url'])): ?>
                  <img src="<?= PATH . $hero['url'] ?>" alt="<?= str_secur($hero['alt'] ?? $hero['title'] ?? 'Image') ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-slate-400"><iconify-icon icon="lucide:image" class="text-3xl"></iconify-icon></div>
                <?php endif; ?>
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-bold text-slate-800 truncate"><?= str_secur($hero['title'] ?? 'Sans titre') ?></div>
                <div class="text-xs text-slate-400 truncate mt-0.5"><?= str_secur($hero['alt'] ?? '—') ?></div>
                <div class="mt-1.5">
                  <?php if (empty($hero['active'])): ?>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-white/40 rounded-full px-3 py-1">Inactive</span>
                  <?php else: ?>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-white/40 rounded-full px-3 py-1">Active</span>
                  <?php endif; ?>
                </div>
              </div>
              <div class="flex flex-col gap-2">
                <a href="<?= PATH ?>?page=dashboard-hero&edit=<?= $hero['id'] ?>" class="neu-button px-3 py-2 text-sm font-bold text-indigo-600" title="Modifier"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                <form method="POST" action="<?= PATH ?>?page=dashboard-hero" onsubmit="return confirm('Supprimer cette image ?');" style="display:inline;">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $hero['id'] ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="neu-button px-3 py-2 text-sm font-bold text-red-600" title="Supprimer"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- ===== MODALE AJOUT / MODIFICATION ===== -->
      <div id="hero-modal" class="fixed inset-0 z-50 <?= isset($editItem) ? 'flex' : 'hidden items-center justify-center' ?> p-4">
        <div class="absolute inset-0 bg-black/50" onclick="dashCloseModal('hero-modal')"></div>
        <div class="relative w-full max-w-lg neu-card p-8 max-h-[90vh] overflow-y-auto">
          <button onclick="dashCloseModal('hero-modal')" class="absolute top-5 right-5 neu-button px-3 py-2 text-slate-500" aria-label="Fermer"><iconify-icon icon="lucide:x"></iconify-icon></button>
          <h2 class="text-xl font-bold mb-6" id="form-title"><?= isset($editItem) ? 'Modifier l\'image Hero' : 'Ajouter une image Hero' ?></h2>
          <form method="POST" action="<?= PATH ?>?page=dashboard-hero" id="hero-form" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="hero-id" value="<?= isset($editItem) ? $editItem['id'] : '' ?>">
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Image *</label>
              <div id="hero-preview" class="w-full h-48 neu-inset rounded-2xl flex items-center justify-center overflow-hidden bg-slate-200 mb-3">
                <?php if (!empty($editItem['url'])): ?>
                  <img src="<?= PATH . $editItem['url'] ?>" alt="Aperçu" class="w-full h-full object-cover">
                <?php else: ?>
                  <iconify-icon icon="lucide:image" class="text-4xl text-slate-400"></iconify-icon>
                <?php endif; ?>
              </div>
              <label class="flex items-center justify-center gap-2 neu-button py-3 text-sm font-bold text-indigo-600 cursor-pointer">
                <iconify-icon icon="lucide:upload"></iconify-icon> Choisir une image
                <input type="file" name="image" id="hero-image" accept="image/*" class="hidden">
              </label>
              <p class="text-xs text-slate-400">JPG, PNG ou WebP — max 2 Mo.</p>
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Titre</label>
              <input type="text" name="title" id="hero-title" value="<?= str_secur($editItem['title'] ?? '') ?>" placeholder="Ex : Formations NTIC au Cameroun" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Texte alternatif (alt)</label>
              <input type="text" name="alt" id="hero-alt" value="<?= str_secur($editItem['alt'] ?? '') ?>" placeholder="Description courte de l'image" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <label class="flex items-center gap-3 mb-6 cursor-pointer text-sm text-slate-600 font-medium">
              <input type="checkbox" name="active" id="hero-active" class="checkbox checkbox-sm border-slate-300" <?= !empty($editItem['active']) ? 'checked' : '' ?>>
              Active sur la page d'accueil
            </label>
            <div class="flex gap-3">
              <button type="submit" class="neu-button flex-1 py-4 bg-indigo-600 text-white font-bold rounded-2xl flex items-center justify-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:save"></iconify-icon> <span id="submit-label"><?= isset($editItem) ? 'Enregistrer les modifications' : 'Ajouter l\'image' ?></span></button>
              <button type="button" onclick="dashCloseModal('hero-modal')" class="neu-button px-5 py-4 font-bold text-slate-600">Annuler</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    var pendingImage = '';
    function setPreview(src) {
      var box = document.getElementById('hero-preview');
      box.innerHTML = src
        ? '<img src="' + src + '" alt="Aperçu" class="w-full h-full object-cover">'
        : '<iconify-icon icon="lucide:image" class="text-4xl text-slate-400"></iconify-icon>';
    }
    function openAddModal() {
      document.getElementById('hero-id').value = '';
      document.getElementById('hero-title').value = '';
      document.getElementById('hero-alt').value = '';
      document.getElementById('hero-active').checked = true;
      document.getElementById('hero-image').value = '';
      document.getElementById('form-title').textContent = 'Ajouter une image Hero';
      document.getElementById('submit-label').textContent = 'Ajouter l\'image';
      setPreview('');
      dashOpenModal('hero-modal');
    }
    document.getElementById('hero-image').addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function (e) { setPreview(e.target.result); };
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>