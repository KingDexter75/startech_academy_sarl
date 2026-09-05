<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
  <style>
    .article-content h2 { font-size: 1.5rem; font-weight: 700; color: #0f172a; padding-top: 1rem; margin-bottom: .75rem; }
    .article-content h3 { font-size: 1.25rem; font-weight: 700; color: #0f172a; padding-top: .75rem; margin-bottom: .5rem; }
    .article-content ul { list-style: disc; padding-left: 1.5rem; margin: .75rem 0; }
    .article-content ol { list-style: decimal; padding-left: 1.5rem; margin: .75rem 0; }
    .article-content a { color: #4f46e5; text-decoration: underline; }
    .article-content blockquote { margin: 2rem 0; }
  </style>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main>
    <!-- ===== EN-TETE DE L'ARTICLE ===== -->
    <section class="pt-20 pb-14 px-6">
      <div class="max-w-3xl mx-auto animate-fade-up">
        <a href="<?= page_url('blog') ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 mb-8 hover:underline">
          <iconify-icon icon="lucide:arrow-left"></iconify-icon> <?= t('Retour au blog') ?>
        </a>
        <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= str_secur($blog['category'] ?: 'Actualité') ?></span>
        <h1 class="text-4xl md:text-5xl font-bold leading-tight text-slate-900 mb-6"><?= str_secur($blog['title']) ?></h1>
        <?php if (!empty($blog['excerpt'])): ?>
          <p class="text-lg text-slate-600 leading-relaxed mb-10"><?= str_secur($blog['excerpt']) ?></p>
        <?php endif; ?>
        <div class="flex items-center gap-4">
          <div class="w-12 h-12 rounded-full neu-inset overflow-hidden flex items-center justify-center font-bold text-indigo-600 text-lg"><?= str_secur(mb_strtoupper(mb_substr($blog['author'] ?: 'S', 0, 1))) ?></div>
          <div>
            <div class="font-bold text-sm"><?= str_secur($blog['author'] ?: 'StarTech Academy') ?></div>
            <div class="text-xs text-slate-400"><?= t('Publié le') ?> <?= date('d/m/Y', strtotime($blog['published_at'])) ?></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== IMAGE PRINCIPALE ===== -->
    <?php if (!empty($blog['cover'])): ?>
      <section class="px-6 pb-14">
        <div class="max-w-4xl mx-auto animate-fade-up delay-100">
          <div class="rounded-3xl neu-inset overflow-hidden h-145 md:h-150">
            <img src="<?= PATH . str_secur($blog['cover']) ?>" alt="<?= str_secur($blog['title']) ?>" class="w-full h-full object-cover">
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ===== CORPS DE L'ARTICLE ===== -->
    <section class="pb-20 px-6">
      <div class="max-w-3xl mx-auto article-content text-slate-600 leading-relaxed text-lg space-y-2">
        <?= $blog['content'] ?>
      </div>

      <!-- ===== AUTEUR ===== -->
      <div class="max-w-3xl mx-auto mt-12">
        <div class="neu-card p-8 flex items-start gap-5">
          <div class="w-16 h-16 rounded-full neu-inset overflow-hidden flex-shrink-0 flex items-center justify-center font-bold text-indigo-600 text-xl"><?= str_secur(mb_strtoupper(mb_substr($blog['author'] ?: 'S', 0, 1))) ?></div>
          <div>
            <h3 class="font-bold text-slate-900 text-lg mb-1"><?= str_secur($blog['author'] ?: 'StarTech Academy') ?></h3>
            <p class="text-sm text-slate-500 leading-relaxed"><?= t('Prestations et formations NTIC · Douala, Cameroun. Formation, Recherche, Innovation.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== ARTICLES SIMILAIRES ===== -->
    <?php if (!empty($related)): ?>
      <section class="py-20 px-6 bg-[#f0f4f8]">
        <div class="max-w-7xl mx-auto">
          <h2 class="text-3xl md:text-4xl font-bold mb-14 text-center"><?= t('Articles similaires') ?></h2>
          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach ($related as $i => $r): ?>
              <a href="<?= page_url('blog-detail', ['id' => $r['id']]) ?>" class="block group animate-fade-up delay-<?= ($i + 1) * 100 ?>">
                <div class="neu-card overflow-hidden p-3 h-full">
                  <div class="rounded-2xl overflow-hidden h-56 bg-slate-200 relative mb-5">
                    <?php if (!empty($r['cover'])): ?>
                      <img src="<?= PATH . str_secur($r['cover']) ?>" alt="<?= str_secur($r['title']) ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <?php else: ?>
                      <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-100">
                        <iconify-icon icon="lucide:newspaper" class="text-5xl text-indigo-200"></iconify-icon>
                      </div>
                    <?php endif; ?>
                  </div>
                  <div class="px-4 pb-5">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest"><?= str_secur($r['category']) ?></span>
                    <h3 class="text-xl font-bold mb-3 mt-2 leading-snug line-clamp-2"><?= str_secur($r['title']) ?></h3>
                    <div class="flex items-center justify-between text-xs text-slate-400">
                      <span><?= date('d/m/Y', strtotime($r['published_at'])) ?></span><span class="text-indigo-600 font-semibold flex items-center gap-1"><?= t('Lire') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></span>
                    </div>
                  </div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- ===== CTA ===== -->
    <section class="py-24 px-6">
      <div class="max-w-5xl mx-auto neu-card p-12 md:p-20 text-center animate-fade-up">
        <h2 class="text-4xl md:text-5xl font-bold mb-8 text-slate-900"><?= t('Envie d\'en savoir plus ?') ?></h2>
        <p class="text-lg text-slate-500 mb-12 max-w-2xl mx-auto"><?= t('Découvrez nos formations, nos logiciels et nos projets au service de l\'innovation camerounaise.') ?></p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
          <a href="<?= page_url('contact') ?>" class="neu-button bg-indigo-600 text-white px-10 py-5 font-bold rounded-2xl hover:bg-indigo-700 transition-all"><?= t('Nous Contacter') ?></a>
          <a href="<?= page_url('portfolio') ?>" class="neu-button px-10 py-5 font-bold rounded-2xl transition-all"><?= t('Voir nos réalisations') ?></a>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>