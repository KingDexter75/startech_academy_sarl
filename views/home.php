<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
    <?php include_once "includes/head.php"; ?>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main>
    <!-- ===== HERO ===== -->
    <section id="hero" class="pt-16 pb-20 md:pt-24 md:pb-28 px-6">
      <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="animate-fade-up min-w-0">
          <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('StarTech Academy · Douala, Cameroun') ?></span>
          <h1 class="text-5xl lg:text-7xl font-bold leading-tight text-slate-900 mb-8"><?= t('Prestations & Formations') ?> <span class="text-indigo-600">NTIC</span></h1>
          <p class="text-lg text-slate-600 mb-10 max-w-lg leading-relaxed"><?= t('The Future Belongs to Us. Entreprise camerounaise spécialisée dans les services informatiques et la formation pratique des jeunes talents en génie logiciel, réseaux, maintenance, énergies renouvelables et plus encore.') ?></p>
          <div class="flex flex-wrap gap-6">
            <a href="<?= page_url('apropos') ?>" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><?= t('Découvrir l\'entreprise') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
            <a href="<?= page_url('services') ?>" class="neu-button px-8 py-4 font-bold rounded-2xl"><?= t('Nos Services') ?></a>
          </div>
        </div>
        <div class="relative reveal-delay-200 min-w-0" data-reveal="right">
          <div class="w-full aspect-square neu-card p-4 md:p-6 relative overflow-hidden rounded-[32px]">
            <div class="absolute inset-0 bg-gradient-to-tr from-indigo-50/50 to-transparent pointer-events-none"></div>
            <div class="swiper hero-swiper relative w-full h-full overflow-hidden rounded-[24px]">
              <div class="swiper-wrapper">
                <?php if (empty($heroes)): ?>
                  <!-- Diapositives par defaut (aucune image en base) -->
                  <?php
                  $defaultSlides = [
                      ['url' => 'assets/img/About.webp',  'title' => 'Formation ingénieur',    'alt' => 'Formation en groupe'],
                      ['url' => 'assets/img/About2.webp', 'title' => 'Réseaux & Télécoms',     'alt' => 'Centre de données'],
                      ['url' => 'assets/img/About3.webp', 'title' => 'Génie logiciel',         'alt' => 'Maintenance informatique'],
                      ['url' => 'assets/img/projet (1).webp', 'title' => 'Développement web', 'alt' => 'Code et développement'],
                  ];
                  foreach ($defaultSlides as $slide): ?>
                    <div class="swiper-slide relative">
                      <img src="<?= PATH . $slide['url'] ?>" alt="<?= str_secur($slide['alt']) ?>" class="w-full h-full object-cover">
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div>
                      <span class="absolute bottom-4 left-4 text-white font-bold text-sm md:text-base"><?= str_secur($slide['title']) ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <?php foreach ($heroes as $h): ?>
                    <div class="swiper-slide relative">
                      <img src="<?= PATH . str_secur($h['url']) ?>" alt="<?= str_secur($h['alt'] ?: $h['title']) ?>" class="w-full h-full object-cover">
                      <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent"></div>
                      <?php if (!empty($h['title'])): ?>
                        <span class="absolute bottom-4 left-4 text-white font-bold text-sm md:text-base"><?= str_secur($h['title']) ?></span>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
              <!-- Boutons de navigation -->
              <div class="swiper-button-prev hero-swiper-nav"></div>
              <div class="swiper-button-next hero-swiper-nav"></div>
              <div class="swiper-pagination hero-swiper-pagination hidden"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== EQUIPE ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Notre Équipe') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Des talents passionnés, unis par une même vision : The Future Belongs to Us.') ?></p>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
          <?php if (empty($equipes)): ?>
            <div class="col-span-2 lg:col-span-4 text-center py-14 text-slate-400">
              <iconify-icon icon="lucide:users" class="text-5xl mb-3 inline-block"></iconify-icon>
              <p class="font-medium"><?= t('Les membres de l\'équipe seront bientôt présentés ici.') ?></p>
            </div>
          <?php else: ?>
            <?php foreach ($equipes as $i => $e): ?>
              <div class="neu-card p-4 text-center animate-fade-up delay-<?= (($i % 4) + 1) * 100 ?>">
                <div class="w-32 h-32 md:w-40 md:h-40 mx-auto rounded-full neu-inset overflow-hidden mb-6">
                  <?php if (!empty($e['image'])): ?>
                    <img src="<?= PATH . str_secur($e['image']) ?>" alt="<?= str_secur($e['name']) ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-4xl font-bold text-indigo-400"><?= str_secur(mb_strtoupper(mb_substr($e['name'], 0, 1))) ?></div>
                  <?php endif; ?>
                </div>
                <h3 class="font-bold text-slate-800 text-lg"><?= str_secur($e['name']) ?></h3>
                <p class="text-xs text-indigo-600 font-bold uppercase tracking-widest mt-1"><?= str_secur($e['role']) ?></p>
                <?php if (!empty($e['bio'])): ?>
                  <p class="text-sm text-slate-500 mt-3 leading-relaxed line-clamp-3"><?= str_secur($e['bio']) ?></p>
                <?php endif; ?>
                <?php if (!empty($e['whatsapp']) || !empty($e['phone'])): ?>
                  <div class="flex justify-center gap-3 mt-5">
                    <?php if (!empty($e['whatsapp'])): ?>
                      <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $e['whatsapp']) ?>" target="_blank" rel="noopener" class="w-11 h-11 rounded-full neu-inset flex items-center justify-center text-emerald-600 transition-transform hover:scale-110" title="<?= t('Contacter sur WhatsApp') ?>">
                        <iconify-icon icon="logos:whatsapp-icon" class="text-xl"></iconify-icon>
                      </a>
                    <?php endif; ?>
                    <?php if (!empty($e['phone'])): ?>
                      <a href="tel:<?= preg_replace('/[^0-9+]/', '', $e['phone']) ?>" class="w-11 h-11 rounded-full neu-inset flex items-center justify-center text-indigo-600 transition-transform hover:scale-110" title="<?= t('Appeler') ?>">
                        <iconify-icon icon="lucide:phone" class="text-xl"></iconify-icon>
                      </a>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ===== STATISTIQUES ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="neu-card p-8 text-center animate-fade-up delay-100">
          <div class="text-4xl font-bold text-indigo-600 mb-2"><?= t('5 ans') ?></div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest"><?= t('D\'expérience au Cameroun') ?></div>
        </div>
        <div class="neu-card p-8 text-center animate-fade-up delay-200">
          <div class="text-4xl font-bold text-emerald-600 mb-2">100+</div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest"><?= t('Jeunes formés') ?></div>
        </div>
        <div class="neu-card p-8 text-center animate-fade-up delay-300">
          <div class="text-4xl font-bold text-orange-600 mb-2">6</div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest"><?= t('Logiciels & applications') ?></div>
        </div>
        <div class="neu-card p-8 text-center animate-fade-up delay-400">
          <div class="text-4xl font-bold text-purple-600 mb-2">5+</div>
          <div class="text-sm font-semibold text-slate-500 uppercase tracking-widest"><?= t('Villes couvertes') ?></div>
        </div>
      </div>
    </section>

    <!-- ===== A PROPOS ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-24">
          <div class="animate-fade-up">
            <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('À Propos de Nous') ?></span>
            <h2 class="text-4xl font-bold mb-6 text-slate-900"><?= t('Une entreprise citoyenne au service de l\'emploi et de l\'innovation') ?></h2>
            <p class="text-slate-500 leading-relaxed mb-6"><?= t('StarTech Academy est une société à responsabilité limitée (SARL) spécialisée dans les prestations de services et formations dans le domaine des NTIC. Créée en juin 2021 à Douala et inscrite au registre de commerce sous le numéro RC/DLA/2021/B/3445, l\'entreprise exerce au Cameroun depuis cinq ans.') ?></p>
            <p class="text-slate-500 leading-relaxed mb-8"><?= t('Face au chômage criard des jeunes diplômés, notre mission est d\'accompagner les jeunes apprenants à acquérir une compétence pratique grâce à nos séances de formation, puis de les intégrer dans nos projets en cours de réalisation. Formation, Recherche, Innovation : notre devise.') ?></p>
            <a href="<?= page_url('apropos') ?>" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl inline-flex items-center gap-2 hover:bg-indigo-700"><?= t('En savoir plus sur nous') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
          <div class="animate-fade-up delay-200">
            <div class="neu-card p-10">
              <div class="flex items-center gap-6 mb-8">
                <div class="w-16 h-16 neu-inset flex items-center justify-center text-indigo-600"><iconify-icon icon="lucide:target" class="text-3xl"></iconify-icon></div>
                <div>
                  <h3 class="text-xl font-bold"><?= t('Notre mission') ?></h3>
                  <p class="text-slate-500 text-sm mt-1"><?= t('Former, intégrer et innover pour bâtir l\'avenir du Cameroun.') ?></p>
                </div>
              </div>
              <div class="space-y-6">
                <div class="flex items-start gap-4">
                  <iconify-icon icon="lucide:graduation-cap" class="text-indigo-500 text-2xl mt-0.5"></iconify-icon>
                  <div><h4 class="font-bold"><?= t('Formation pratique') ?></h4><p class="text-sm text-slate-500"><?= t('Acquisition d\'un savoir-faire réel, au-delà du diplôme.') ?></p></div>
                </div>
                <div class="flex items-start gap-4">
                  <iconify-icon icon="lucide:rocket" class="text-emerald-500 text-2xl mt-0.5"></iconify-icon>
                  <div><h4 class="font-bold"><?= t('Intégration professionnelle') ?></h4><p class="text-sm text-slate-500"><?= t('Les meilleurs apprenants rejoignent nos projets concrets.') ?></p></div>
                </div>
                <div class="flex items-start gap-4">
                  <iconify-icon icon="lucide:lightbulb" class="text-orange-500 text-2xl mt-0.5"></iconify-icon>
                  <div><h4 class="font-bold"><?= t('Innovation') ?></h4><p class="text-sm text-slate-500"><?= t('Des applications « Made in Cameroon » et des datacenters à venir.') ?></p></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== VALEURS ===== -->
        <div class="text-center mb-14 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Nos Valeurs') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Qualité, créativité, esprit d\'équipe et intégrité : des valeurs qui guident chacune de nos actions.') ?></p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
          <div class="neu-card p-6 text-center animate-fade-up delay-100">
            <div class="w-16 h-16 mx-auto neu-inset flex items-center justify-center text-indigo-600 mb-4"><iconify-icon icon="lucide:gem" class="text-3xl"></iconify-icon></div>
            <h3 class="font-bold text-slate-800"><?= t('Qualité') ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed mt-2"><?= t('Qualité des produits, des services et des Hommes qui composent notre équipe.') ?></p>
          </div>
          <div class="neu-card p-6 text-center animate-fade-up delay-200">
            <div class="w-16 h-16 mx-auto neu-inset flex items-center justify-center text-emerald-600 mb-4"><iconify-icon icon="lucide:sparkles" class="text-3xl"></iconify-icon></div>
            <h3 class="font-bold text-slate-800"><?= t('Créativité') ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed mt-2"><?= t('L\'acte créatif comme essence même de notre existence.') ?></p>
          </div>
          <div class="neu-card p-6 text-center animate-fade-up delay-300">
            <div class="w-16 h-16 mx-auto neu-inset flex items-center justify-center text-orange-600 mb-4"><iconify-icon icon="lucide:users" class="text-3xl"></iconify-icon></div>
            <h3 class="font-bold text-slate-800"><?= t('Esprit d\'équipe') ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed mt-2"><?= t('Chacun contribue, à son niveau, à l\'atteinte de notre vision.') ?></p>
          </div>
          <div class="neu-card p-6 text-center animate-fade-up delay-400">
            <div class="w-16 h-16 mx-auto neu-inset flex items-center justify-center text-blue-600 mb-4"><iconify-icon icon="lucide:shield-check" class="text-3xl"></iconify-icon></div>
            <h3 class="font-bold text-slate-800"><?= t('Intégrité') ?></h3>
            <p class="text-xs text-slate-500 leading-relaxed mt-2"><?= t('Une réputation solide bâtie sur la confiance et l\'éthique.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== TEMOIGNAGES (commentaires approuves depuis la base) ===== -->
    <?php if (!empty($temoignages)): ?>
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Ils nous font confiance') ?></h2>
          <p class="text-slate-500"><?= t('Établissements scolaires, commerces, pharmacies et associations à travers le Cameroun.') ?></p>
        </div>
        
        <!-- Conteneur de témoignages avec défilement en boucle (Swiper loop) -->
        <div class="swiper testimonials-swiper p-6">
          <div class="swiper-wrapper">
            <?php
              // Duplication du contenu pour garantir une boucle continue
              $temoignageSlides = array_merge($temoignages, $temoignages);
              foreach ($temoignageSlides as $i => $t):
            ?>
            <div class="swiper-slide h-auto">
              <div class="neu-card p-8 h-full">
                <div class="flex items-center gap-4 mb-6">
                  <div class="w-12 h-12 rounded-full neu-inset flex items-center justify-center font-bold text-indigo-600 uppercase"><?= str_secur(mb_substr($t['author'], 0, 2)) ?></div>
                  <div><div class="font-bold"><?= str_secur($t['author']) ?></div><div class="text-xs text-slate-400"><?= date('d/m/Y', strtotime($t['comment_date'])) ?></div></div>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed italic">"<?= str_secur($t['message']) ?>"</p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <!-- Boutons de navigation -->
          <div class="swiper-button-prev testimonials-swiper-nav"></div>
          <div class="swiper-button-next testimonials-swiper-nav"></div>
          <div class="swiper-pagination testimonials-swiper-pagination hidden"></div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- ===== TEMOIGNAGES : LAISSEZ UN COMMENTAIRE ===== -->
    <section id="commentaire" class="py-24 px-6">
      <div class="max-w-3xl mx-auto">
        <div class="text-center mb-12 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Laissez-nous un commentaire') ?></h2>
          <p class="text-slate-500"><?= t('Votre avis compte : partagez votre expérience avec StarTech Academy.') ?></p>
        </div>

        <?php if (flash_has('error')): ?>
          <div class="flash-msg mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 animate-fade-up">
            <div class="flex items-center gap-3">
              <iconify-icon icon="lucide:alert-circle" class="text-xl"></iconify-icon>
              <span class="font-semibold"><?= flash_get('error') ?></span>
            </div>
          </div>
        <?php endif; ?>
        <?php if (flash_has('success')): ?>
          <div class="flash-msg mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 animate-fade-up">
            <div class="flex items-center gap-3">
              <iconify-icon icon="lucide:check-circle" class="text-xl"></iconify-icon>
              <span class="font-semibold"><?= flash_get('success') ?></span>
            </div>
          </div>
        <?php endif; ?>

        <form method="POST" action="" class="neu-card p-8" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="form" value="commentaire">
          <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700"><?= t('Nom complet *') ?></label>
              <input type="text" name="author" required class="input w-full h-14 rounded-2xl p-4" placeholder="<?= t('Votre nom') ?>">
            </div>
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700"><?= t('Email') ?></label>
              <input type="email" name="email" class="input w-full h-14 rounded-2xl p-4" placeholder="exemple@email.com">
            </div>
          </div>
          <div class="space-y-2 mb-6">
            <label class="block text-sm font-bold text-slate-700"><?= t('Votre commentaire *') ?></label>
            <textarea name="message" rows="5" required class="textarea w-full rounded-2xl p-4" placeholder="<?= t('Partagez votre expérience avec StarTech Academy...') ?>"></textarea>
          </div>
          <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700">
              <iconify-icon icon="lucide:send"></iconify-icon> <?= t('Envoyer mon commentaire') ?>
            </button>
            <span class="text-xs text-slate-400"><?= t('Les commentaires sont publiés après modération.') ?></span>
          </div>
        </form>
      </div>
    </section>

    <!-- ===== PORTFOLIO (APERCU) ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Nos Réalisations') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Logiciels métiers, applications mobiles, formations et infrastructures réseaux livrés par nos équipes.') ?></p>
        </div>
        <?php if (!empty($portfolios)): ?>
          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach (array_slice($portfolios, 0, 6) as $i => $p): ?>
              <article class="neu-card overflow-hidden animate-fade-up delay-<?= (($i % 3) + 1) * 100 ?>">
                <?php if (!empty($p['image'])): ?>
                  <img src="<?= PATH . str_secur($p['image']) ?>" alt="<?= str_secur($p['title']) ?>" class="w-full h-48 object-cover">
                <?php endif; ?>
                <div class="p-6">
                  <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50"><?= str_secur($p['category']) ?></span>
                  <h3 class="font-bold text-slate-800 text-lg mt-3"><?= str_secur($p['title']) ?></h3>
                  <?php if (!empty($p['location'])): ?>
                    <p class="text-xs text-slate-400 mt-1"><iconify-icon icon="lucide:map-pin" class="inline"></iconify-icon> <?= str_secur($p['location']) ?></p>
                  <?php endif; ?>
                  <p class="text-sm text-slate-500 leading-relaxed mt-3 line-clamp-3"><?= str_secur($p['description']) ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="text-center mt-12">
            <a href="<?= page_url('portfolio') ?>" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl inline-flex items-center gap-2 hover:bg-indigo-700"><?= t('Voir tout le portfolio') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
        <?php else: ?>
          <div class="neu-card p-10 text-center text-slate-500 max-w-xl mx-auto">
            <iconify-icon icon="lucide:folder-open" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p><?= t('Les réalisations seront bientôt disponibles.') ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== BLOG (DERNIERS ARTICLES) ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Derniers Articles') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Actualités, tutoriels et conseils de nos experts NTIC.') ?></p>
        </div>
        <?php if (!empty($blogs)): ?>
          <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($blogs as $i => $b): ?>
              <article class="neu-card overflow-hidden animate-fade-up delay-<?= ($i + 1) * 100 ?>">
                <a href="<?= page_url('blog-detail', ['id' => $b['id']]) ?>">
                  <?php if (!empty($b['cover'])): ?>
                    <img src="<?= PATH . str_secur($b['cover']) ?>" alt="<?= str_secur($b['title']) ?>" class="w-full h-44 object-cover">
                  <?php else: ?>
                    <div class="w-full h-44 bg-gradient-to-br from-indigo-100 to-slate-100 flex items-center justify-center">
                      <iconify-icon icon="lucide:newspaper" class="text-5xl text-indigo-300"></iconify-icon>
                    </div>
                  <?php endif; ?>
                  <div class="p-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest text-orange-600 bg-orange-50"><?= str_secur($b['category']) ?></span>
                    <h3 class="font-bold text-slate-800 text-lg mt-3 line-clamp-2"><?= str_secur($b['title']) ?></h3>
                    <?php if (!empty($b['excerpt'])): ?>
                      <p class="text-sm text-slate-500 leading-relaxed mt-2 line-clamp-3"><?= str_secur($b['excerpt']) ?></p>
                    <?php endif; ?>
                    <div class="flex items-center justify-between mt-4 text-xs text-slate-400">
                      <span><iconify-icon icon="lucide:user" class="inline"></iconify-icon> <?= str_secur($b['author'] ?: 'StarTech Academy') ?></span>
                      <span><iconify-icon icon="lucide:calendar" class="inline"></iconify-icon> <?= date('d/m/Y', strtotime($b['published_at'])) ?></span>
                    </div>
                  </div>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
          <div class="text-center mt-12">
            <a href="<?= page_url('blog') ?>" class="neu-button bg-orange-500 text-white px-8 py-4 font-bold rounded-2xl inline-flex items-center gap-2 hover:bg-orange-600"><?= t('Tous les articles') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
        <?php else: ?>
          <div class="neu-card p-10 text-center text-slate-500 max-w-xl mx-auto">
            <iconify-icon icon="lucide:newspaper" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p><?= t('Aucun article publié pour le moment.') ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== CTA FINAL ===== -->
    <section class="py-24 px-6">
      <div class="max-w-5xl mx-auto neu-card p-12 md:p-20 text-center animate-fade-up">
        <h2 class="text-4xl md:text-5xl font-bold mb-8 text-slate-900"><?= t('Prêt à transformer votre vision en réalité ?') ?></h2>
        <p class="text-lg text-slate-500 mb-12 max-w-2xl mx-auto"><?= t('Le futur appartient à ceux qui maîtrisent la technologie. StarTech Academy vous accompagne dans votre montée en compétences.') ?></p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
          <a href="<?= page_url('contact') ?>" class="neu-button bg-indigo-600 text-white px-10 py-5 font-bold rounded-2xl hover:bg-indigo-700 transition-all"><?= t('Nous Contacter') ?></a>
          <a href="<?= page_url('tarifs') ?>" class="neu-button px-10 py-5 font-bold rounded-2xl transition-all"><?= t('Voir les Tarifs') ?></a>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>

  <script>
    /* Initialisation de Swiper : hero (image) et témoignages (défilement en boucle) */
    document.addEventListener('DOMContentLoaded', function () {
      // Hero : défilement automatique avec boucle
      var heroEl = document.querySelector('.hero-swiper');
      if (heroEl && window.Swiper) {
        new Swiper(heroEl, {
          loop: true,
          speed: 300,
          autoplay: { delay: 3000, disableOnInteraction: false },
          navigation: { nextEl: '.hero-swiper .swiper-button-next', prevEl: '.hero-swiper .swiper-button-prev' },
          pagination: { el: '.hero-swiper .swiper-pagination', clickable: true }
        });
      }

      // Témoignages : défilement en boucle, plusieurs par vue, auto-play
      var testEl = document.querySelector('.testimonials-swiper');
      if (testEl && window.Swiper) {
        new Swiper(testEl, {
          loop: true,
          speed: 800,
          spaceBetween: 24,
          centeredSlides: false,
          autoplay: { delay: 3000, disableOnInteraction: false },
          navigation: { nextEl: '.testimonials-swiper .swiper-button-next', prevEl: '.testimonials-swiper .swiper-button-prev' },
          pagination: { el: '.testimonials-swiper .swiper-pagination', clickable: true },
          breakpoints: {
            0:   { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1200: { slidesPerView: 3 }
          }
        });
      }
    });
  </script>
</body>
</html>
