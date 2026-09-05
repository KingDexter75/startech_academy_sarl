<!DOCTYPE html>
<html lang="fr">
<head>
  <?php include_once "includes/head.php"; ?>
  <style>
    .blog-content h2 { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin: 1.5rem 0 .75rem; }
    .blog-content h3 { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 1.25rem 0 .6rem; }
    .blog-content p { margin: .75rem 0; }
    .blog-content ul { list-style: disc; padding-left: 1.5rem; margin: .75rem 0; }
    .blog-content ol { list-style: decimal; padding-left: 1.5rem; margin: .75rem 0; }
    .blog-content blockquote { border-left: 4px solid #4f46e5; padding: 1rem 1.25rem; margin: 1.25rem 0; background: rgba(79,70,229,.06); border-radius: .75rem; font-style: italic; }
    .blog-content a { color: #4f46e5; text-decoration: underline; }
  </style>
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
        <h2 class="text-xl font-bold">Articles de blog</h2>
        <a href="<?= PATH ?>?page=dashboard-blog-add" class="neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Rédiger</a>
      </div>

      <div id="blog-list" class="space-y-4 max-w-4xl">
        <?php if (empty($blogs)): ?>
          <div class="neu-card p-8 text-center text-slate-500">
            <iconify-icon icon="lucide:newspaper" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p>Aucun article pour le moment.</p>
            <a href="<?= PATH ?>?page=dashboard-blog-add" class="mt-4 neu-button bg-indigo-600 text-white px-5 py-2.5 font-bold rounded-2xl flex items-center gap-2 mx-auto hover:bg-indigo-700"><iconify-icon icon="lucide:plus"></iconify-icon> Écrire le premier</a>
          </div>
        <?php else: ?>
          <?php foreach ($blogs as $b): ?>
            <div class="neu-card p-4 flex items-center gap-5">
              <div class="w-24 h-24 flex-shrink-0 neu-inset rounded-2xl overflow-hidden">
                <?php if (!empty($b['cover'])): ?>
                  <img src="<?= PATH . $b['cover'] ?>" alt="<?= str_secur($b['title']) ?>" class="w-full h-full object-cover">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center text-slate-400"><iconify-icon icon="lucide:image" class="text-3xl"></iconify-icon></div>
                <?php endif; ?>
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-[11px] font-bold uppercase tracking-widest text-indigo-600"><?= str_secur($b['category'] ?? 'Article') ?></div>
                <div class="font-bold text-slate-800 mt-0.5 truncate"><?= str_secur($b['title']) ?></div>
                <div class="text-xs text-slate-400 mt-0.5"><?= str_secur($b['author'] ?? '') ?> · <?= date('d/m/Y', strtotime($b['published_at'])) ?></div>
                <div class="text-xs text-slate-500 mt-1 line-clamp-2"><?= str_secur($b['excerpt'] ?? '') ?></div>
              </div>
              <div class="flex flex-col gap-2">
                <a href="<?= PATH ?>?page=dashboard-blog-add&edit=<?= $b['id'] ?>" class="neu-button px-3 py-2 text-sm font-bold text-indigo-600" title="Modifier"><iconify-icon icon="lucide:pencil"></iconify-icon></a>
                <form method="POST" action="<?= PATH ?>?page=dashboard-blog" onsubmit="return confirm('Supprimer cet article ?');" style="display:inline;">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $b['id'] ?>">
                  <?= csrf_field() ?>
                  <button type="submit" class="neu-button px-3 py-2 text-sm font-bold text-red-600" title="Supprimer"><iconify-icon icon="lucide:trash-2"></iconify-icon></button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </main>
  </div>

</body>
</html>