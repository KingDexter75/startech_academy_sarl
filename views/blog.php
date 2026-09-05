<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
  <script src="<?= PATH ?>assets/js/pagination.js" defer></script>
  <script src="<?= PATH ?>assets/js/blog.js" defer></script>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main>
    <!-- ===== HERO ===== -->
    <section class="pt-16 pb-14 px-6 text-center animate-fade-up">
      <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Blog & Actualités') ?></span>
      <h1 class="text-5xl lg:text-6xl font-bold leading-tight text-slate-900 mb-6"><?= t('Les dernières ') ?><span class="text-indigo-600"><?= t('actualités tech') ?></span></h1>
      <p class="text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed"><?= t('Veille technologique, conseils de formation, coulisses de nos projets et tendances du monde numérique.') ?></p>
    </section>

    <!-- ===== ARTICLE MIS EN AVANT ===== -->
    <section class="px-6 pb-16">
      <div class="max-w-7xl mx-auto">
        <?php $featured = !empty($blogs) ? $blogs[0] : null; ?>
        <?php if ($featured !== null): ?>
          <a href="<?= page_url('blog-detail', ['id' => $featured['id']]) ?>" class="block animate-fade-up" id="blog-featured">
            <div class="neu-card overflow-hidden grid lg:grid-cols-2 group">
              <div class="h-72 lg:h-full relative overflow-hidden bg-slate-200">
                <?php if (!empty($featured['cover'])): ?>
                  <img src="<?= PATH . str_secur($featured['cover']) ?>" alt="<?= str_secur($featured['title']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                <?php else: ?>
                  <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-100 to-slate-100">
                    <iconify-icon icon="lucide:newspaper" class="text-6xl text-indigo-300"></iconify-icon>
                  </div>
                <?php endif; ?>
              </div>
              <div class="p-10 md:p-14 flex flex-col justify-center">
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-4"><?= t('À la une') ?> · <?= str_secur($featured['category']) ?></span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6 leading-tight"><?= str_secur($featured['title']) ?></h2>
                <?php if (!empty($featured['excerpt'])): ?>
                  <p class="text-slate-500 leading-relaxed mb-8 line-clamp-3"><?= str_secur($featured['excerpt']) ?></p>
                <?php endif; ?>
                <div class="flex items-center gap-4">
                  <div class="w-12 h-12 rounded-full neu-inset overflow-hidden flex items-center justify-center font-bold text-indigo-600"><?= str_secur(mb_strtoupper(mb_substr($featured['author'] ?: 'S', 0, 1))) ?></div>
                  <div>
                    <div class="font-bold text-sm"><?= str_secur($featured['author'] ?: 'StarTech Academy') ?></div>
                    <div class="text-xs text-slate-400"><?= date('d/m/Y', strtotime($featured['published_at'])) ?></div>
                  </div>
                </div>
              </div>
            </div>
          </a>
        <?php else: ?>
          <div class="text-center py-14 text-slate-400 animate-fade-up">
            <iconify-icon icon="lucide:newspaper" class="text-5xl mb-3 inline-block"></iconify-icon>
            <p class="font-medium"><?= t('Aucun article publié pour le moment.') ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== GRILLE D'ARTICLES ===== -->
    <section class="py-14 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-10" id="blog-grid">
        <?php if (!empty($blogs) && count($blogs) > 1): ?>
          <?php foreach (array_slice($blogs, 1) as $i => $b): ?>
            <a href="<?= page_url('blog-detail', ['id' => $b['id']]) ?>" class="blog-item block group animate-fade-up delay-<?= (($i % 3) + 1) * 100 ?>">
              <div class="neu-card overflow-hidden p-3">
                <div class="rounded-2xl overflow-hidden h-56 bg-slate-200 relative mb-5">
                  <?php if (!empty($b['cover'])): ?>
                    <img src="<?= PATH . str_secur($b['cover']) ?>" alt="<?= str_secur($b['title']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-orange-50 to-slate-100">
                      <iconify-icon icon="lucide:newspaper" class="text-5xl text-orange-200"></iconify-icon>
                    </div>
                  <?php endif; ?>
                </div>
                <div class="px-4 pb-5">
                  <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest"><?= str_secur($b['category']) ?></span>
                  <h3 class="text-xl font-bold mb-3 mt-2 leading-snug line-clamp-2"><?= str_secur($b['title']) ?></h3>
                  <?php if (!empty($b['excerpt'])): ?>
                    <p class="text-sm text-slate-500 leading-relaxed mb-4 line-clamp-2"><?= str_secur($b['excerpt']) ?></p>
                  <?php endif; ?>
                  <div class="flex items-center justify-between text-xs text-slate-400">
                    <span><?= date('d/m/Y', strtotime($b['published_at'])) ?></span><span class="text-indigo-600 font-semibold flex items-center gap-1"><?= t('Lire') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></span>
                  </div>
                </div>
              </div>
            </a>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="col-span-full text-center py-14 text-slate-400">
            <iconify-icon icon="lucide:inbox" class="text-5xl mb-3 inline-block"></iconify-icon>
            <p class="font-medium"><?= t('D\'autres articles arrivent bientôt.') ?></p>
          </div>
        <?php endif; ?>
      </div>

      <!-- ===== PAGINATION ===== -->
      <div class="max-w-7xl mx-auto flex justify-center gap-3 mt-14" id="pagination"></div>
    </section>

    <!-- ===== NEWSLETTER ===== -->
    <section class="py-24 px-6">
      <div class="max-w-4xl mx-auto neu-card p-12 text-center animate-fade-up">
        <h2 class="text-3xl md:text-4xl font-bold mb-4 text-slate-900"><?= t('Ne manquez aucun article') ?></h2>
        <p class="text-slate-500 mb-10 max-w-xl mx-auto"><?= t('Recevez notre veille technologique et nos conseils directement dans votre boîte mail, chaque mois.') ?></p>
        <form action="mailto:startech.academy237@gmail.com" method="post" enctype="text/plain" class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto">
          <input type="email" required placeholder="votre@email.com" class="input w-full h-14 rounded-2xl px-5">
          <button type="submit" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl"><?= t('S\'abonner') ?></button>
        </form>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>

</body>
</html>
