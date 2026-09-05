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
    <section class="pt-16 pb-20 px-6">
      <div class="max-w-7xl mx-auto text-center animate-fade-up">
        <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Qui sommes-nous ?') ?></span>
        <h1 class="text-5xl lg:text-7xl font-bold leading-tight text-slate-900 mb-8">StarTech Academy<br><span class="text-indigo-600">The Future Belongs to Us</span></h1>
        <p class="text-xl text-slate-600 mb-12 max-w-3xl mx-auto leading-relaxed"><?= t('Société à responsabilité limitée spécialisée dans les prestations de service et les formations dans le domaine des NTIC. Active au Cameroun depuis 2021, nous accompagnons les talents vers l\'acquisition d\'un véritable savoir-faire pratique.') ?></p>
        <div class="flex flex-wrap justify-center gap-6">
          <a href="<?= page_url('services') ?>" class="neu-button bg-indigo-600 text-white px-8 py-4 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700"><?= t('Nos Départements') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          <a href="<?= page_url('contact') ?>" class="neu-button px-8 py-4 font-bold rounded-2xl"><?= t('Nous Contacter') ?></a>
        </div>
      </div>
    </section>

    <!-- ===== CREATION & EVOLUTION ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto space-y-24">

        <!-- Création -->
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-indigo-600"><iconify-icon icon="lucide:rocket" class="text-8xl"></iconify-icon></div>
          </div>
          <div class="animate-fade-up">
            <span class="text-indigo-600 font-bold uppercase tracking-widest text-sm"><?= t('Création') ?></span>
            <h2 class="text-4xl font-bold mt-2 mb-6"><?= t('Une entreprise citoyenne née d\'un constat') ?></h2>
            <p class="text-slate-600 leading-relaxed text-lg mb-6"><?= t('Créée en <strong>juin 2021</strong>, Startech Academy SARL est une entreprise dont la mission principale est d\'effectuer des prestations de service en informatique. Inscrite au registre de commerce sous le numéro <strong>RC/DLA/2021/B/3445</strong>, elle exerce au Cameroun depuis cinq ans déjà.') ?></p>
            <p class="text-slate-600 leading-relaxed text-lg"><?= t('Face au chômage criard des jeunes diplômés, l\'entreprise a décidé de contribuer à sa façon à la réduction de ce phénomène sans cesse croissant. En effet, nous avons constaté que la plupart des étudiants vont à l\'école avec pour unique objectif l\'obtention de leur diplôme en fin d\'année, sans accorder d\'importance à l\'acquisition d\'un savoir-faire pratique. C\'est pourquoi, en tant qu\'entreprise citoyenne, la Startech Academy s\'est donné pour mission d\'accompagner ces jeunes apprenants afin de leur permettre d\'acquérir une compétence pratique grâce aux séances de formation organisées, puis de les intégrer dans nos différents projets en cours de réalisation.') ?></p>
          </div>
        </div>

        <!-- Evolution -->
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="order-2 lg:order-1 animate-fade-up">
            <span class="text-emerald-600 font-bold uppercase tracking-widest text-sm"><?= t('Évolution') ?></span>
            <h2 class="text-4xl font-bold mt-2 mb-6"><?= t('Des réalisations concrètes qui parlent d\'elles-mêmes') ?></h2>
            <p class="text-slate-600 leading-relaxed text-lg mb-6"><?= t('Depuis sa création, la Startech Academy s\'est démarquée grâce à un grand nombre de réalisations, parmi lesquelles :') ?></p>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('La formation de plus d\'une <strong>centaine de jeunes</strong>, dont plusieurs ont rejoint nos rangs.') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Des applications « Made in Cameroon » disponibles sur les stores.') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Une expertise en sécurité, administration réseau, domotique et énergies renouvelables.') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Des projets ambitieux : département dédié aux applications « Made in Cameroon » et datacenters pour sécuriser les données des entreprises locales.') ?></span></li>
            </ul>
            <a href="<?= page_url('portfolio') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-emerald-600 mt-6"><?= t('Voir nos réalisations') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
          <div class="order-1 lg:order-2 neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-emerald-600"><iconify-icon icon="lucide:trophy" class="text-8xl"></iconify-icon></div>
          </div>
        </div>

      </div>
    </section>

    <!-- ===== REALISATIONS CLES ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Nos réalisations clés') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Des logiciels et applications déployés dans plusieurs villes du Cameroun.') ?></p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="neu-card p-8 animate-fade-up delay-100">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-indigo-600"><iconify-icon icon="lucide:school" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">Phœnix (Shoomann)</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Logiciel de gestion des établissements scolaires.') ?></p>
            <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest"><?= t('Douala &amp; Yaoundé · 8+ établissements') ?></span>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-200">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-emerald-600"><iconify-icon icon="lucide:shopping-cart" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">LOGESCO</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Logiciel de gestion commerciale.') ?></p>
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest"><?= t('Douala &amp; Bafoussam · une dizaine de commerces') ?></span>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-orange-600"><iconify-icon icon="lucide:pill" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">PHARMA-SOFT</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Logiciel de gestion des pharmacies.') ?></p>
            <span class="text-xs font-bold text-orange-600 uppercase tracking-widest">Douala, Yaoundé &amp; Ebolowa</span>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-100">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-blue-600"><iconify-icon icon="lucide:users" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">LOGIT</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Logiciel de gestion des tontines.') ?></p>
            <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Carrière Douala &amp; Dschang</span>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-200">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-purple-600"><iconify-icon icon="lucide:smartphone" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">BiZi</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Application mobile de vente et d\'échange d\'articles.') ?></p>
            <span class="text-xs font-bold text-purple-600 uppercase tracking-widest">App Store &amp; Play Store</span>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-300">
            <div class="w-14 h-14 neu-inset flex items-center justify-center mb-5 text-pink-600"><iconify-icon icon="lucide:chef-hat" class="text-2xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-2">Gooo</h3>
            <p class="text-sm text-slate-500 mb-3"><?= t('Application mobile pour apprendre à cuisiner.') ?></p>
            <span class="text-xs font-bold text-pink-600 uppercase tracking-widest">App Store &amp; Play Store</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== ORGANISATION : 5 DEPARTEMENTS ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Notre Organisation') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('La structure organisationnelle de Startech Academy comprend cinq principaux départements.') ?></p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="neu-card p-10 animate-fade-up delay-100">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-indigo-600"><iconify-icon icon="lucide:code-2" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3">StarTech Software</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-4"><?= t('Produit des applications pour tout type d\'environnement : mobiles (Android &amp; iOS), web et desktop.') ?></p>
            <ul class="space-y-2 text-sm text-slate-500">
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:smartphone" class="text-indigo-500 text-sm"></iconify-icon> <?= t('Applications mobiles') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:globe" class="text-indigo-500 text-sm"></iconify-icon> <?= t('Applications web &amp; sites') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:monitor" class="text-indigo-500 text-sm"></iconify-icon> <?= t('Applications desktop') ?></li>
            </ul>
          </div>
          <div class="neu-card p-10 animate-fade-up delay-200">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-emerald-600"><iconify-icon icon="lucide:network" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3">StarTech Network</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-4"><?= t('Conçoit des architectures réseaux pour les entreprises et assure leur bon fonctionnement.') ?></p>
            <ul class="space-y-2 text-sm text-slate-500">
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon> <?= t('Architectures réseaux personnalisées') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon> <?= t('Administration (Windows, Linux, Cisco)') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon> <?= t('Vidéosurveillance &amp; audit sécurité') ?></li>
            </ul>
          </div>
          <div class="neu-card p-10 animate-fade-up delay-300">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-orange-600"><iconify-icon icon="lucide:cpu" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3">StarTech Computer</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-4"><?= t('Services de maintenance pour les équipements informatiques.') ?></p>
            <ul class="space-y-2 text-sm text-slate-500">
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon> <?= t('Maintenance hardware (dépannage, montage)') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon> <?= t('Maintenance software &amp; systèmes') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon> <?= t('Gestion des parcs informatiques') ?></li>
            </ul>
          </div>
          <div class="neu-card p-10 animate-fade-up delay-100">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-blue-600"><iconify-icon icon="lucide:sun" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3">StarTech Energy</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-4"><?= t('Département révolutionnaire dédié aux énergies renouvelables.') ?></p>
            <ul class="space-y-2 text-sm text-slate-500">
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon> <?= t('Installation de réseaux électriques solaires') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon> <?= t('Maintenance du réseau électrique') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon> <?= t('Supervision des installations') ?></li>
            </ul>
          </div>
          <div class="neu-card p-10 animate-fade-up delay-200">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-purple-600"><iconify-icon icon="lucide:graduation-cap" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3">StarTech Training</h3>
            <p class="text-slate-500 text-sm leading-relaxed mb-4"><?= t('L\'Academy en charge des formations pratiques et innovantes dans les NTIC.') ?></p>
            <ul class="space-y-2 text-sm text-slate-500">
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon> <?= t('Formations pratiques et innovantes') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon> <?= t('Intégration des meilleurs apprenants') ?></li>
              <li class="flex items-center gap-2"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon> <?= t('Accompagnement des porteurs de projets') ?></li>
            </ul>
          </div>
          <div class="neu-card p-10 flex flex-col justify-center items-center text-center animate-fade-up delay-300">
            <div class="w-16 h-16 neu-inset flex items-center justify-center mb-6 text-indigo-600"><iconify-icon icon="lucide:target" class="text-3xl"></iconify-icon></div>
            <h3 class="text-xl font-bold mb-3"><?= t('Notre Devise') ?></h3>
            <p class="text-indigo-600 font-bold uppercase tracking-widest text-sm leading-relaxed"><?= t('Formation<br>Recherche<br>Innovation') ?></p>
            <p class="text-slate-500 text-sm mt-4"><?= t('Au service des jeunes talents et des entreprises du Cameroun.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== OBJECTIFS & VALEURS ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
          <!-- Objectifs -->
          <div class="animate-fade-up">
            <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Nos Objectifs') ?></span>
            <h2 class="text-4xl font-bold mb-8"><?= t('« Formation – Recherche – Innovation »') ?></h2>
            <p class="text-slate-500 leading-relaxed mb-8"><?= t('Pour honorer notre devise, l\'entreprise s\'est fixé des objectifs clairs, au service de la satisfaction de notre clientèle.') ?></p>
            <div class="space-y-5">
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 neu-inset flex items-center justify-center text-indigo-600 flex-shrink-0"><iconify-icon icon="lucide:user-check" class="text-xl"></iconify-icon></div>
                <p class="text-slate-600 leading-relaxed"><?= t('Satisfaire la clientèle.') ?></p>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 neu-inset flex items-center justify-center text-emerald-600 flex-shrink-0"><iconify-icon icon="lucide:clock" class="text-xl"></iconify-icon></div>
                <p class="text-slate-600 leading-relaxed"><?= t('Respect des délais de livraison, accompagné d\'un service après-vente.') ?></p>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 neu-inset flex items-center justify-center text-orange-600 flex-shrink-0"><iconify-icon icon="lucide:lightbulb" class="text-xl"></iconify-icon></div>
                <p class="text-slate-600 leading-relaxed"><?= t('Apporter des solutions innovantes aux maux qui minent la société.') ?></p>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 neu-inset flex items-center justify-center text-blue-600 flex-shrink-0"><iconify-icon icon="lucide:graduation-cap" class="text-xl"></iconify-icon></div>
                <p class="text-slate-600 leading-relaxed"><?= t('Offrir des formations de qualité à nos différents apprenants.') ?></p>
              </div>
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 neu-inset flex items-center justify-center text-purple-600 flex-shrink-0"><iconify-icon icon="lucide:radar" class="text-xl"></iconify-icon></div>
                <p class="text-slate-600 leading-relaxed"><?= t('Effectuer en performance la veille technologique.') ?></p>
              </div>
            </div>
          </div>

          <!-- Valeurs -->
          <div class="animate-fade-up delay-200">
            <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-emerald-600 mb-6 inline-block"><?= t('Nos Valeurs') ?></span>
            <h2 class="text-4xl font-bold mb-8"><?= t('Ce qui nous guide au quotidien') ?></h2>
            <div class="space-y-6">
              <div class="neu-card p-8">
                <div class="flex items-center gap-4 mb-3">
                  <div class="w-12 h-12 neu-inset flex items-center justify-center text-indigo-600"><iconify-icon icon="lucide:gem" class="text-2xl"></iconify-icon></div>
                  <h3 class="text-xl font-bold"><?= t('Qualité') ?></h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed"><?= t('La StarTech Academy met beaucoup d\'accent sur la qualité des produits et l\'efficacité des services. Cette qualité passe par le respect des procédures, mais aussi la qualité des Hommes : votre compétence et votre créativité.') ?></p>
              </div>
              <div class="neu-card p-8">
                <div class="flex items-center gap-4 mb-3">
                  <div class="w-12 h-12 neu-inset flex items-center justify-center text-emerald-600"><iconify-icon icon="lucide:sparkles" class="text-2xl"></iconify-icon></div>
                  <h3 class="text-xl font-bold"><?= t('Créativité') ?></h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed"><?= t('StarTech Academy considère l\'acte créatif comme l\'essence même de son existence. Grâce à votre enthousiasme, votre inspiration et vos émotions profondes, nous transformons les informations en de véritables stratégies de développement.') ?></p>
              </div>
              <div class="neu-card p-8">
                <div class="flex items-center gap-4 mb-3">
                  <div class="w-12 h-12 neu-inset flex items-center justify-center text-orange-600"><iconify-icon icon="lucide:users" class="text-2xl"></iconify-icon></div>
                  <h3 class="text-xl font-bold"><?= t('L\'esprit d\'équipe') ?></h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed"><?= t('Grâce à la gestion participative et au team spirit, chacun contribue à l\'atteinte de notre vision. C\'est l\'effort de chacun à son niveau qui permettra le développement de l\'entreprise.') ?></p>
              </div>
              <div class="neu-card p-8">
                <div class="flex items-center gap-4 mb-3">
                  <div class="w-12 h-12 neu-inset flex items-center justify-center text-blue-600"><iconify-icon icon="lucide:shield-check" class="text-2xl"></iconify-icon></div>
                  <h3 class="text-xl font-bold"><?= t('L\'intégrité') ?></h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed"><?= t('C\'est l\'une des qualités humaines indispensables dans notre vie professionnelle. Plus qu\'une simple image, l\'intégrité apporte la confiance des homologues et de la hiérarchie, et confère à l\'entreprise une réputation solide.') ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== ORGANIGRAMME ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Organigramme') ?></span>
          <h2 class="text-4xl font-bold mb-4"><?= t('Structure organisationnelle') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Une organisation claire au service de la performance et de la satisfaction de nos clients.') ?></p>
        </div>

        <!-- Direction générale -->
        <div class="max-w-2xl mx-auto mb-10 animate-fade-up">
          <div class="neu-card p-8 text-center">
            <div class="w-14 h-14 neu-inset mx-auto flex items-center justify-center text-indigo-600 mb-4"><iconify-icon icon="lucide:briefcase" class="text-2xl"></iconify-icon></div>
            <h3 class="text-2xl font-bold"><?= t('Direction Générale') ?></h3>
            <p class="text-sm text-slate-500 mt-2"><?= t('Élabore la politique générale managériale, définit les objectifs à court, moyen et long terme et coordonne l\'ensemble des activités de l\'entreprise.') ?></p>
          </div>
        </div>

        <!-- Piliers -->
        <div class="grid md:grid-cols-3 gap-8 mb-10">
          <div class="neu-card p-8 text-center animate-fade-up delay-100">
            <div class="w-12 h-12 neu-inset mx-auto flex items-center justify-center text-emerald-600 mb-3"><iconify-icon icon="lucide:settings" class="text-2xl"></iconify-icon></div>
            <h4 class="text-lg font-bold"><?= t('Direction Technique') ?></h4>
            <p class="text-sm text-slate-500 mt-2"><?= t('Centre de fonctionnement de l\'entreprise : tous les projets y sont pensés, planifiés et réalisés, sous l\'œil vigilant de la direction générale.') ?></p>
          </div>
          <div class="neu-card p-8 text-center animate-fade-up delay-200">
            <div class="w-12 h-12 neu-inset mx-auto flex items-center justify-center text-orange-600 mb-3"><iconify-icon icon="lucide:megaphone" class="text-2xl"></iconify-icon></div>
            <h4 class="text-lg font-bold"><?= t('Direction Commerciale') ?></h4>
            <p class="text-sm text-slate-500 mt-2"><?= t('Définit la politique commerciale et marketing, recherche de nouveaux clients et assure l\'effectivité du service après-vente.') ?></p>
          </div>
          <div class="neu-card p-8 text-center animate-fade-up delay-300">
            <div class="w-12 h-12 neu-inset mx-auto flex items-center justify-center text-purple-600 mb-3"><iconify-icon icon="lucide:graduation-cap" class="text-2xl"></iconify-icon></div>
            <h4 class="text-lg font-bold"><?= t('Academy StarTech') ?></h4>
            <p class="text-sm text-slate-500 mt-2"><?= t('Offre l\'information innovante dans différents domaines des NTIC et assure le suivi des apprenants après leur séance de formation.') ?></p>
          </div>
        </div>

        <!-- Sous-structures -->
        <div class="grid md:grid-cols-3 gap-8">
          <div class="neu-card p-8 animate-fade-up delay-100">
            <h5 class="text-xs font-bold text-emerald-600 uppercase tracking-widest mb-5"><?= t('Direction Technique') ?></h5>
            <div class="space-y-3 text-sm">
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:code-2" class="text-emerald-500"></iconify-icon> StarTech Software</div>
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:network" class="text-emerald-500"></iconify-icon> StarTech Network</div>
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:sun" class="text-emerald-500"></iconify-icon> StarTech Energy</div>
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:cpu" class="text-emerald-500"></iconify-icon> StarTech Computer</div>
            </div>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-200">
            <h5 class="text-xs font-bold text-orange-600 uppercase tracking-widest mb-5"><?= t('Direction Commerciale') ?></h5>
            <div class="space-y-3 text-sm">
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:megaphone" class="text-orange-500"></iconify-icon> <?= t('Service Marketing') ?></div>
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:headphones" class="text-orange-500"></iconify-icon> <?= t('Service Après-Vente') ?></div>
            </div>
          </div>
          <div class="neu-card p-8 animate-fade-up delay-300">
            <h5 class="text-xs font-bold text-purple-600 uppercase tracking-widest mb-5"><?= t('Academy StarTech') ?></h5>
            <div class="space-y-3 text-sm">
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:book-open" class="text-purple-500"></iconify-icon> <?= t('Offre de Formation') ?></div>
              <div class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:clipboard-list" class="text-purple-500"></iconify-icon> <?= t('Suivi des Projets') ?></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== NOTRE EQUIPE (depuis le dashboard) ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Équipe') ?></span>
          <h2 class="text-4xl font-bold mb-4"><?= t('Les visages de StarTech Academy') ?></h2>
          <p class="text-slate-500 max-w-2xl mx-auto"><?= t('Des talents passionnés au service de vos projets. Contactez-les directement.') ?></p>
        </div>
        <?php if (!empty($equipes)): ?>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($equipes as $i => $e): ?>
              <div class="neu-card p-4 text-center animate-fade-up delay-<?= (($i % 4) + 1) * 100 ?>">
                <div class="w-32 h-32 md:w-40 md:h-40 mx-auto rounded-full neu-inset overflow-hidden mb-6">
                  <?php if (!empty($e['image'])): ?>
                    <img src="<?= PATH . str_secur($e['image']) ?>" alt="<?= str_secur($e['name']) ?>" class="w-full h-full object-cover">
                  <?php else: ?>
                    <div class="w-full h-full flex items-center justify-center text-5xl font-bold text-indigo-400"><?= str_secur(mb_strtoupper(mb_substr($e['name'], 0, 1))) ?></div>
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
          </div>
        <?php else: ?>
          <div class="neu-card p-10 text-center text-slate-500 max-w-xl mx-auto">
            <iconify-icon icon="lucide:users" class="text-4xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
            <p><?= t('La présentation de l\'équipe sera bientôt disponible.') ?></p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ===== FICHE D'IDENTIFICATION ===== -->
    <section class="py-24 px-6">
      <div class="max-w-4xl mx-auto">
        <div class="text-center mb-14 animate-fade-up">
          <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Fiche d\'identification') ?></span>
          <h2 class="text-4xl font-bold mb-4"><?= t('Startech Academy en bref') ?></h2>
          <p class="text-slate-500"><?= t('Toutes les informations officielles de l\'entreprise.') ?></p>
        </div>
        <div class="neu-card p-8 md:p-12 overflow-x-auto animate-fade-up delay-100">
          <table class="w-full text-left text-sm">
            <tbody>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Dénomination sociale') ?></td><td class="py-4 text-slate-600">STARTECH ACADEMY</td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Date de création') ?></td><td class="py-4 text-slate-600"><?= t('Juin 2021') ?></td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Statut juridique') ?></td><td class="py-4 text-slate-600"><?= t('Société à Responsabilité Limitée (SARL)') ?></td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Adresse') ?></td><td class="py-4 text-slate-600"><?= t('Douala PK-11, Cameroun') ?></td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Numéro de registre de commerce (RCCM)') ?></td><td class="py-4 text-slate-600">RC/DLA/2021/B/3445</td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Secteur d\'activité') ?></td><td class="py-4 text-slate-600"><?= t('Secteur tertiaire') ?></td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Activité') ?></td><td class="py-4 text-slate-600"><?= t('Prestations de services (production de logiciels et applications, administration et réseaux et sécurité, maintenance informatique, télécommunications, domotique) et formation dans le domaine des NTIC') ?></td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Téléphone') ?></td><td class="py-4 text-slate-600">+237 657 53 59 84 / 682 47 11 85</td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Adresse mail') ?></td><td class="py-4 text-slate-600">startech.academy237@gmail.com</td></tr>
              <tr class="border-b border-slate-200"><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Slogan') ?></td><td class="py-4 text-slate-600">THE FUTURE BELONGS TO US</td></tr>
              <tr><td class="py-4 pr-6 font-bold text-slate-700 align-top whitespace-nowrap"><?= t('Devise') ?></td><td class="py-4 text-slate-600"><?= t('FORMATION – RECHERCHE – INNOVATION') ?></td></tr>
            </tbody>
          </table>
        </div>
        <div class="neu-card p-8 md:p-10 mt-10 text-center animate-fade-up delay-200">
          <h3 class="text-2xl font-bold mb-4 text-slate-900"><?= t('Plan de localisation') ?></h3>
          <p class="text-slate-500 mb-6"><?= t('Retrouvez-nous à Douala, PK-11, au Cameroun.') ?></p>
          <a href="<?= page_url('contact') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-indigo-600"><?= t('Nous localiser') ?> <iconify-icon icon="lucide:map-pin"></iconify-icon></a>
        </div>
      </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="pb-24 px-6">
      <div class="max-w-5xl mx-auto neu-card p-12 md:p-20 text-center animate-fade-up">
        <h2 class="text-4xl md:text-5xl font-bold mb-8 text-slate-900"><?= t('Envie de nous rejoindre ou de collaborer ?') ?></h2>
        <p class="text-lg text-slate-500 mb-12 max-w-2xl mx-auto"><?= t('Que vous soyez étudiant, porteur de projet ou entreprise, StarTech Academy vous accompagne : The Future Belongs to Us.') ?></p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
          <a href="<?= page_url('inscription') ?>" class="neu-button bg-indigo-600 text-white px-10 py-5 font-bold rounded-2xl hover:bg-indigo-700 transition-all"><?= t('S\'inscrire à une formation') ?></a>
          <a href="<?= page_url('contact') ?>" class="neu-button px-10 py-5 font-bold rounded-2xl transition-all"><?= t('Nous Contacter') ?></a>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>