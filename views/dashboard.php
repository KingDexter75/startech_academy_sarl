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
      <?php if (flash_has('info')): ?>
        <div class="flash-msg mb-6 p-4 neu-card bg-blue-50 border-blue-200 animate-fade-up">
          <div class="flex items-center gap-3 text-blue-700">
            <iconify-icon icon="lucide:info" class="text-xl"></iconify-icon>
            <span class="font-semibold"><?= flash_get('info') ?></span>
          </div>
        </div>
      <?php endif; ?>

      <!-- Stats -->
      <section class="grid grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
        <a href="<?= PATH ?>?page=dashboard-hero" class="neu-card p-8 text-center hover:-translate-y-1 transition-all duration-300">
          <div class="text-4xl font-bold text-indigo-600 mb-2"><?= $stats['hero'] ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Images Hero</div>
        </a>
        <a href="<?= PATH ?>?page=dashboard-portfolio" class="neu-card p-8 text-center hover:-translate-y-1 transition-all duration-300">
          <div class="text-4xl font-bold text-emerald-600 mb-2"><?= $stats['portfolio'] ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Portfolios</div>
        </a>
        <a href="<?= PATH ?>?page=dashboard-blog" class="neu-card p-8 text-center hover:-translate-y-1 transition-all duration-300">
          <div class="text-4xl font-bold text-orange-600 mb-2"><?= $stats['blog'] ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Articles de blog</div>
        </a>
        <a href="<?= PATH ?>?page=dashboard-equipe" class="neu-card p-8 text-center hover:-translate-y-1 transition-all duration-300">
          <div class="text-4xl font-bold text-purple-600 mb-2"><?= $stats['equipe'] ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Membres de l'équipe</div>
        </a>
        <a href="<?= PATH ?>?page=dashboard-commentaires" class="neu-card p-8 text-center hover:-translate-y-1 transition-all duration-300">
          <div class="text-4xl font-bold text-pink-600 mb-2"><?= $stats['comments'] ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest">Commentaires</div>
        </a>
      </section>

      <!-- Accès rapides -->
      <section>
        <h2 class="text-2xl font-bold mb-6">Gestion du contenu</h2>
        <div class="grid md:grid-cols-2 gap-6">
          <a href="<?= PATH ?>?page=dashboard-hero" class="neu-card p-8 flex items-start gap-5 group hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center text-indigo-600 flex-shrink-0"><iconify-icon icon="lucide:image" class="text-2xl"></iconify-icon></div>
            <div>
              <h3 class="text-lg font-bold mb-1">Images de la page Hero</h3>
              <p class="text-sm text-slate-500 leading-relaxed">Ajouter, consulter et modifier les images affichées en haut de la page d'accueil.</p>
            </div>
          </a>
          <a href="<?= PATH ?>?page=dashboard-portfolio" class="neu-card p-8 flex items-start gap-5 group hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center text-emerald-600 flex-shrink-0"><iconify-icon icon="lucide:folder-open" class="text-2xl"></iconify-icon></div>
            <div>
              <h3 class="text-lg font-bold mb-1">Portfolios</h3>
              <p class="text-sm text-slate-500 leading-relaxed">Ajouter, modifier et consulter les projets et réalisations du portfolio.</p>
            </div>
          </a>
          <a href="<?= PATH ?>?page=dashboard-blog" class="neu-card p-8 flex items-start gap-5 group hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center text-orange-600 flex-shrink-0"><iconify-icon icon="lucide:newspaper" class="text-2xl"></iconify-icon></div>
            <div>
              <h3 class="text-lg font-bold mb-1">Articles de blog</h3>
              <p class="text-sm text-slate-500 leading-relaxed">Consulter, ajouter et modifier les articles publiés sur le blog.</p>
            </div>
          </a>
          <a href="<?= PATH ?>?page=dashboard-equipe" class="neu-card p-8 flex items-start gap-5 group hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center text-purple-600 flex-shrink-0"><iconify-icon icon="lucide:users" class="text-2xl"></iconify-icon></div>
            <div>
              <h3 class="text-lg font-bold mb-1">Membres de l'équipe</h3>
              <p class="text-sm text-slate-500 leading-relaxed">Consulter, ajouter et supprimer les membres présentés sur le site.</p>
            </div>
          </a>
          <a href="<?= PATH ?>?page=dashboard-commentaires" class="neu-card p-8 flex items-start gap-5 group hover:-translate-y-1 transition-all duration-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center text-pink-600 flex-shrink-0"><iconify-icon icon="lucide:message-square" class="text-2xl"></iconify-icon></div>
            <div>
              <h3 class="text-lg font-bold mb-1">Commentaires</h3>
              <p class="text-sm text-slate-500 leading-relaxed">Consulter, laisser et modifier les commentaires reçus des visiteurs.</p>
            </div>
          </a>
        </div>
      </section>

      <!-- Astuce -->
      <section class="mt-10">
        <div class="neu-card p-8 flex items-start gap-4">
          <iconify-icon icon="lucide:lightbulb" class="text-3xl text-indigo-500 flex-shrink-0 mt-1"></iconify-icon>
          <div>
            <h3 class="font-bold text-lg mb-1">Astuce</h3>
            <p class="text-sm text-slate-500 leading-relaxed">Les contenus sont enregistrés en base de données. Les images sont uploadées de façon sécurisée (2 Mo max, JPG/PNG/WebP).</p>
          </div>
        </div>
      </section>
    </main>
  </div>

</body>
</html>