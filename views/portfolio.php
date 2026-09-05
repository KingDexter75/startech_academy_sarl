<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
  <script src="<?= PATH ?>assets/js/pagination.js" defer></script>
  <script src="<?= PATH ?>assets/js/portfolio.js" defer></script>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main>
    <!-- ===== HERO + FILTRES ===== -->
    <section class="pt-20 pb-16 px-6">
      <div class="max-w-7xl mx-auto text-center animate-fade-up">
        <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block">The future belongs to us</span>
        <h1 class="text-5xl lg:text-6xl font-bold leading-tight text-slate-900 mb-8">StarTech <span class="text-indigo-600">Academy Portfolio</span></h1>
        <p class="text-lg text-slate-600 mb-12 max-w-2xl mx-auto leading-relaxed"><?= t('Découvrez nos logiciels, applications mobiles et projets d\'infrastructure déployés à travers le Cameroun.') ?></p>

        <div class="flex flex-wrap justify-center gap-4 mb-16">
          <button class="filter-btn neu-button px-6 py-3 font-bold active" data-filter="all"><?= t('Tout') ?></button>
          <button class="filter-btn neu-button px-6 py-3 font-bold" data-filter="logiciel"><?= t('Logiciels') ?></button>
          <button class="filter-btn neu-button px-6 py-3 font-bold" data-filter="mobile"><?= t('Applications mobiles') ?></button>
          <button class="filter-btn neu-button px-6 py-3 font-bold" data-filter="formation"><?= t('Formation') ?></button>
          <button class="filter-btn neu-button px-6 py-3 font-bold" data-filter="reseau"><?= t('Réseaux') ?> &amp; <?= t('Sécurité') ?></button>
        </div>
      </div>

      <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-10" id="project-grid">
        <?php if (empty($portfolios)): ?>
          <div class="col-span-full text-center py-14 text-slate-400">
            <iconify-icon icon="lucide:folder-open" class="text-5xl mb-3 inline-block"></iconify-icon>
            <p class="font-medium"><?= t('Nos réalisations seront bientôt présentées ici.') ?></p>
          </div>
        <?php else: ?>
          <?php
          $catColors = [
              'logiciel'  => 'text-indigo-600',
              'mobile'    => 'text-purple-600',
              'formation' => 'text-orange-600',
              'reseau'    => 'text-emerald-600',
          ];
          foreach ($portfolios as $i => $p): ?>
            <div class="project-item animate-fade-up" data-category="<?= str_secur($p['category']) ?>">
              <div class="neu-card overflow-hidden p-3 group cursor-pointer">
                <div class="rounded-2xl overflow-hidden h-64 bg-slate-200 relative mb-4">
                  <?php if (!empty($p['image'])): ?>
                    <img src="<?= PATH . str_secur($p['image']) ?>" alt="<?= str_secur($p['title']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-slate-100">
                      <iconify-icon icon="lucide:folder-open" class="text-5xl text-indigo-300"></iconify-icon>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="px-4 pb-4">
                  <span class="text-xs font-bold <?= $catColors[$p['category']] ?? 'text-indigo-600' ?> uppercase mb-2 block">
                    <?= str_secur($p['category']) ?><?= !empty($p['location']) ? ' · ' . str_secur($p['location']) : '' ?>
                  </span>
                  <h3 class="text-xl font-bold"><?= str_secur($p['title']) ?></h3>
                  <p class="text-sm text-slate-500 mt-2 line-clamp-3"><?= str_secur($p['description']) ?></p>
                  <?php if (!empty($p['link'])): ?>
                    <a href="<?= str_secur($p['link']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 mt-3"><?= t('Voir le projet') ?> <iconify-icon icon="lucide:external-link"></iconify-icon></a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- ===== PAGINATION ===== -->
      <div class="max-w-7xl mx-auto flex justify-center gap-3 mt-14" id="pagination"></div>
    </section>

    <!-- ===== TEMOIGNAGES (commentaires approuves depuis la base) ===== -->
    <?php if (!empty($temoignages)): ?>
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto text-center mb-16 animate-fade-up">
        <h2 class="text-4xl font-bold mb-4"><?= t('Témoignages') ?></h2>
        <p class="text-slate-500"><?= t('Ils utilisent nos logiciels et nous font confiance pour leur formation.') ?></p>
      </div>
      <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($temoignages as $i => $t): ?>
        <div class="neu-card p-8 animate-fade-up delay-<?= ($i % 4 + 1) * 100 ?>">
          <div class="flex items-center gap-4 mb-6">
            <div class="w-12 h-12 rounded-full neu-inset flex items-center justify-center font-bold text-indigo-600 uppercase"><?= str_secur(mb_substr($t['author'], 0, 2)) ?></div>
            <div><div class="font-bold"><?= str_secur($t['author']) ?></div><div class="text-xs text-slate-400"><?= date('d/m/Y', strtotime($t['comment_date'])) ?></div></div>
          </div>
          <p class="text-slate-500 text-sm leading-relaxed italic">"<?= str_secur($t['message']) ?>"</p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <!-- ===== CTA ===== -->
    <section class="py-24 px-6">
      <div class="max-w-5xl mx-auto neu-card p-12 md:p-20 text-center animate-fade-up">
        <h2 class="text-4xl md:text-5xl font-bold mb-8 text-slate-900"><?= t('Un projet technologique en tête ?') ?></h2>
        <p class="text-lg text-slate-500 mb-12 max-w-2xl mx-auto"><?= t('Parlons-en. Notre équipe vous accompagne de l\'audit jusqu\'à la livraison.') ?></p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
          <a href="<?= page_url('contact') ?>" class="neu-button bg-indigo-600 text-white px-10 py-5 font-bold rounded-2xl hover:bg-indigo-700 transition-all"><?= t('Nous Contacter') ?></a>
          <a href="<?= page_url('tarifs') ?>" class="neu-button px-10 py-5 font-bold rounded-2xl transition-all"><?= t('Voir les Tarifs') ?></a>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>

</body>
</html>
