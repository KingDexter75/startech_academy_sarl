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
        <h2 class="text-xl font-bold">Projets Portfolio</h2>
        <button onclick="openAddModal()" class="neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter</button>
      </div>

      <div id="portfolio-list" class="space-y-4 max-w-4xl">
        <?php if (empty($portfolios)): ?>
          <div class="neu-card p-8 text-center text-slate-500">
            <iconify-icon icon="lucide:folder-open" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p>Aucun projet pour le moment.</p>
            <button onclick="openAddModal()" class="mt-4 neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 mx-auto hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Ajouter le premier</button>
          </div>
        <?php else: ?>
          <?php foreach ($portfolios as $p): ?>
            <div class="neu-card p-4 flex items-center gap-5">
              <div class="w-24 h-24 flex-shrink-0 neu-inset rounded-2xl overflow-hidden">
                <?php if (!empty($p['image'])): ?>
                  <img src="<?= PATH . $p['image'] ?>" alt="<?= str_secur($p['title']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-slate-400"><iconify-icon icon="lucide:image" class="text-3xl"></iconify-icon></div>
                <?php endif; ?>
              </div>
              <div class="flex-1 min-w-0">
                <div class="font-bold text-slate-800"><?= str_secur($p['title']) ?></div>
                <div class="text-[11px] font-bold uppercase tracking-widest text-indigo-600 mt-0.5"><?= str_secur($p['category'] ?? 'Projet') ?></div>
                <div class="text-xs text-slate-400 mt-1 truncate"><?= str_secur($p['location'] ?? '') ?></div>
                <div class="text-xs text-slate-500 mt-1 line-clamp-2"><?= str_secur($p['description'] ?? '') ?></div>
              </div>
              <div class="flex flex-col gap-2">
                <a href="<?= PATH ?>?page=dashboard-portfolio&edit=<?= $p['id'] ?>" class="neu-button px-3 py-2 text-sm font-bold text-indigo-600" title="Modifier"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                <form method="POST" action="<?= PATH ?>?page=dashboard-portfolio" onsubmit="return confirm('Supprimer ce projet ?');" style="display:inline;">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $p['id'] ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="neu-button px-3 py-2 text-sm font-bold text-red-600" title="Supprimer"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div id="portfolio-modal" class="fixed inset-0 z-50 <?= isset($editItem) ? 'flex' : 'hidden items-center justify-center' ?> p-4">
        <div class="absolute inset-0 bg-black/50" onclick="dashCloseModal('portfolio-modal')"></div>
        <div class="relative w-full max-w-lg neu-card p-8 max-h-[90vh] overflow-y-auto">
          <button onclick="dashCloseModal('portfolio-modal')" class="absolute top-5 right-5 neu-button px-3 py-2 text-slate-500" aria-label="Fermer"><iconify-icon icon="lucide:x"></iconify-icon></button>
          <h2 class="text-xl font-bold mb-6" id="form-title">Ajouter un portfolio</h2>
          <form method="POST" action="<?= PATH ?>?page=dashboard-portfolio" id="portfolio-form" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="portfolio-id" value="<?= isset($editItem) ? $editItem['id'] : '' ?>">
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Titre *</label>
              <input type="text" name="title" id="portfolio-title" required value="<?= str_secur($editItem['title'] ?? '') ?>" placeholder="Ex : LOGESCO" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Image *</label>
              <div id="portfolio-preview" class="w-full h-44 neu-inset rounded-2xl flex items-center justify-center overflow-hidden bg-slate-200 mb-3">
                <?php if (!empty($editItem['image'])): ?>
                  <img src="<?= PATH . $editItem['image'] ?>" alt="Aperçu" class="w-full h-full object-cover">
                <?php else: ?>
                  <iconify-icon icon="lucide:image" class="text-4xl text-slate-400"></iconify-icon>
                <?php endif; ?>
              </div>
              <label class="flex items-center justify-center gap-2 neu-button py-3 text-sm font-bold text-indigo-600 cursor-pointer">
                <iconify-icon icon="lucide:upload"></iconify-icon> Choisir une image
                <input type="file" name="image" id="portfolio-image" accept="image/*" class="hidden">
              </label>
              <p class="text-xs text-slate-400">JPG, PNG ou WebP — max 2 Mo.</p>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-5">
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Catégorie</label>
                <div class="relative">
                  <select name="category" id="portfolio-category" class="select w-full h-14 rounded-2xl px-4">
                    <option value="logiciel" <?= (!isset($editItem) || ($editItem['category'] ?? '') === 'logiciel') ? 'selected' : '' ?>>Logiciel</option>
                    <option value="mobile" <?= isset($editItem) && ($editItem['category'] ?? '') === 'mobile' ? 'selected' : '' ?>>Application mobile</option>
                    <option value="formation" <?= isset($editItem) && ($editItem['category'] ?? '') === 'formation' ? 'selected' : '' ?>>Formation</option>
                    <option value="reseau" <?= isset($editItem) && ($editItem['category'] ?? '') === 'reseau' ? 'selected' : '' ?>>Réseaux & Sécurité</option>
                  </select>
                  <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400"><iconify-icon icon="lucide:chevron-down"></iconify-icon></div>
                </div>
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Lieu / Villes</label>
                <input type="text" name="location" id="portfolio-location" value="<?= str_secur($editItem['location'] ?? '') ?>" placeholder="Douala, Yaoundé" class="input w-full h-14 rounded-2xl p-4">
              </div>
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Description</label>
              <textarea name="description" id="portfolio-description" rows="3" placeholder="Courte description du projet..." class="textarea w-full rounded-2xl p-4"><?= str_secur($editItem['description'] ?? '') ?></textarea>
            </div>
            <div class="space-y-2 mb-6">
              <label class="block text-sm font-bold text-slate-700">Lien (optionnel)</label>
              <input type="url" name="link" id="portfolio-link" value="<?= str_secur($editItem['link'] ?? '') ?>" placeholder="https://exemple.com" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="flex gap-3">
              <button type="submit" class="neu-button flex-1 py-4 bg-indigo-600 text-white font-bold rounded-2xl flex items-center justify-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:save"></iconify-icon> <span id="submit-label"><?= isset($editItem) ? 'Enregistrer les modifications' : 'Ajouter le portfolio' ?></span></button>
              <button type="button" onclick="dashCloseModal('portfolio-modal')" class="neu-button px-5 py-4 font-bold text-slate-600">Annuler</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    function setPreview(src) {
      var box = document.getElementById('portfolio-preview');
      box.innerHTML = src
        ? '<img src="' + src + '" alt="Aperçu" class="w-full h-full object-cover">'
        : '<iconify-icon icon="lucide:image" class="text-4xl text-slate-400"></iconify-icon>';
    }
    function openAddModal() {
      document.getElementById('portfolio-id').value = '';
      document.getElementById('portfolio-title').value = '';
      document.getElementById('portfolio-category').value = 'logiciel';
      document.getElementById('portfolio-location').value = '';
      document.getElementById('portfolio-description').value = '';
      document.getElementById('portfolio-link').value = '';
      document.getElementById('portfolio-image').value = '';
      document.getElementById('form-title').textContent = 'Ajouter un portfolio';
      document.getElementById('submit-label').textContent = 'Ajouter le portfolio';
      setPreview('');
      dashOpenModal('portfolio-modal');
    }
    document.getElementById('portfolio-image').addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) { dashToast('Fichier trop volumineux (max 2 Mo).', 'error'); return; }
      var reader = new FileReader();
      reader.onload = function (e) { setPreview(e.target.result); };
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>