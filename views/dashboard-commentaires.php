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
      <?php if (flash_has('info')): ?>
        <div class="flash-msg mb-6 p-4 neu-card bg-blue-50 border-blue-200 animate-fade-up">
          <div class="flex items-center gap-3 text-blue-700">
            <iconify-icon icon="lucide:info" class="text-xl"></iconify-icon>
            <span class="font-semibold"><?= flash_get('info') ?></span>
          </div>
        </div>
      <?php endif; ?>

      <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold">Commentaires reçus</h2>
        <button onclick="openAddModal()" class="neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Laisser un commentaire</button>
      </div>

      <div class="space-y-4 max-w-4xl">
        <?php if (empty($commentaires)): ?>
          <div class="neu-card p-8 text-center text-slate-500">
            <iconify-icon icon="lucide:message-square" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p>Aucun commentaire pour le moment.</p>
            <button onclick="openAddModal()" class="mt-4 neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 mx-auto hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Publier le premier</button>
          </div>
        <?php else: ?>
          <?php foreach ($commentaires as $c): ?>
            <?php $initial = mb_strtoupper(mb_substr($c['author'] ?? '?', 0, 1)); ?>
            <div class="neu-card p-5 flex items-start gap-4">
              <div class="w-12 h-12 flex-shrink-0 rounded-full neu-inset flex items-center justify-center font-bold text-pink-600"><?= str_secur($initial) ?></div>
              <div class="flex-1 min-w-0">
                <div class="flex items-baseline gap-2 flex-wrap">
                  <span class="font-bold text-slate-800"><?= str_secur($c['author']) ?></span>
                  <span class="text-xs text-slate-400"><?= date('d/m/Y', strtotime($c['comment_date'])) ?><?= !empty($c['email']) ? ' · ' . str_secur($c['email']) : '' ?></span>
                  <?php if (!empty($c['approved'])): ?>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600 bg-emerald-50 rounded-full px-3 py-1">Approuvé</span>
                  <?php else: ?>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-slate-100 rounded-full px-3 py-1">En attente</span>
                  <?php endif; ?>
                </div>
                <p class="text-sm text-slate-500 mt-1 leading-relaxed whitespace-pre-line break-words"><?= str_secur($c['message']) ?></p>
                <div class="flex flex-wrap gap-2 mt-3">
                  <?php if (!empty($c['approved'])): ?>
                    <a href="<?= PATH ?>?page=dashboard-commentaires&unapprove=<?= $c['id'] ?>&csrf=<?= csrf_token() ?>" class="neu-button px-3 py-1.5 text-xs font-bold text-orange-600" title="Masquer du site"><iconify-icon icon="lucide:eye-off" class="mr-1"></iconify-icon>Masquer</a>
                  <?php else: ?>
                    <a href="<?= PATH ?>?page=dashboard-commentaires&approve=<?= $c['id'] ?>&csrf=<?= csrf_token() ?>" class="neu-button px-3 py-1.5 text-xs font-bold text-emerald-600" title="Approuver"><iconify-icon icon="lucide:check" class="mr-1"></iconify-icon>Approuver</a>
                  <?php endif; ?>
                  <a href="<?= PATH ?>?page=dashboard-commentaires&edit=<?= $c['id'] ?>" class="neu-button px-3 py-1.5 text-xs font-bold text-indigo-600" title="Modifier"><iconify-icon icon="lucide:pencil" class="mr-1"></iconify-icon>Modifier</a>
                  <form method="POST" action="<?= PATH ?>?page=dashboard-commentaires" onsubmit="return confirm('Supprimer ce commentaire ?');" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="neu-button px-3 py-1.5 text-xs font-bold text-red-600" title="Supprimer"><iconify-icon icon="lucide:trash-2" class="mr-1"></iconify-icon>Supprimer</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- ===== MODALE AJOUT / MODIFICATION ===== -->
      <div id="comment-modal" class="fixed inset-0 z-50 <?= isset($editItem) ? 'flex' : 'hidden items-center justify-center' ?> p-4">
        <div class="absolute inset-0 bg-black/50" onclick="dashCloseModal('comment-modal')"></div>
        <div class="relative w-full max-w-lg neu-card p-8 max-h-[90vh] overflow-y-auto">
          <button onclick="dashCloseModal('comment-modal')" class="absolute top-5 right-5 neu-button px-3 py-2 text-slate-500" aria-label="Fermer"><iconify-icon icon="lucide:x"></iconify-icon></button>
          <h2 class="text-xl font-bold mb-6" id="form-title"><?= isset($editItem) ? 'Modifier le commentaire' : 'Laisser un commentaire' ?></h2>
          <form method="POST" action="<?= PATH ?>?page=dashboard-commentaires" id="comment-form">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" id="comment-id" value="<?= isset($editItem) ? $editItem['id'] : '' ?>">
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Nom de l'auteur *</label>
              <input type="text" name="author" id="comment-author" required value="<?= str_secur($editItem['author'] ?? '') ?>" placeholder="Ex : Jean-Paul Etoundi" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Email</label>
              <input type="email" name="email" id="comment-email" value="<?= str_secur($editItem['email'] ?? '') ?>" placeholder="exemple@email.com" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Commentaire *</label>
              <textarea name="message" id="comment-message" rows="4" required placeholder="Votre message..." class="textarea w-full rounded-2xl p-4"><?= str_secur($editItem['message'] ?? '') ?></textarea>
            </div>
            <div class="space-y-2 mb-5">
              <label class="block text-sm font-bold text-slate-700">Date</label>
              <input type="date" name="comment_date" id="comment-date" value="<?= isset($editItem) ? substr($editItem['comment_date'], 0, 10) : date('Y-m-d') ?>" class="input w-full h-14 rounded-2xl p-4">
            </div>
            <label class="flex items-center gap-3 mb-6 cursor-pointer text-sm text-slate-600 font-medium">
              <input type="checkbox" name="approved" id="comment-approved" class="checkbox checkbox-sm border-slate-300" <?= !isset($editItem) || !empty($editItem['approved']) ? 'checked' : '' ?>>
              Approuvé (visible sur le site)
            </label>
            <div class="flex gap-3">
              <button type="submit" class="neu-button flex-1 py-4 bg-indigo-600 text-white font-bold rounded-2xl flex items-center justify-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:send"></iconify-icon> <?= isset($editItem) ? 'Enregistrer les modifications' : 'Publier le commentaire' ?></button>
              <?php if (isset($editItem)): ?>
                <a href="<?= PATH ?>?page=dashboard-commentaires" class="neu-button px-5 py-4 font-bold text-slate-600">Annuler</a>
              <?php else: ?>
                <button type="button" onclick="dashCloseModal('comment-modal')" class="neu-button px-5 py-4 font-bold text-slate-600">Annuler</button>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    function openAddModal() {
      document.getElementById('comment-id').value = '';
      document.getElementById('comment-author').value = '';
      document.getElementById('comment-email').value = '';
      document.getElementById('comment-message').value = '';
      document.getElementById('comment-date').value = new Date().toISOString().slice(0, 10);
      document.getElementById('comment-approved').checked = true;
      document.getElementById('form-title').textContent = 'Laisser un commentaire';
      dashOpenModal('comment-modal');
    }
  </script>
</body>
</html>