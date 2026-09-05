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
    <section class="pt-20 pb-28 px-6">
      <div class="max-w-7xl mx-auto text-center animate-fade-up">
        <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Nos 5 Départements') ?></span>
        <h1 class="text-5xl lg:text-7xl font-bold leading-tight text-slate-900 mb-8">StarTech Academy<br><span class="text-indigo-600">The Future Belongs to Us</span></h1>
        <p class="text-xl text-slate-600 mb-12 max-w-2xl mx-auto leading-relaxed"><?= t('Cinq départements spécialisés pour vos prestations informatiques et vos formations NTIC : logiciel, réseaux, maintenance, énergies renouvelables et formation.') ?></p>
        <div class="flex justify-center">
          <div class="w-24 h-24 neu-flat rounded-full flex items-center justify-center animate-bounce transition-all duration-1000 bounce-slow">
            <iconify-icon icon="lucide:chevron-down" class="text-3xl text-indigo-600"></iconify-icon>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== SERVICES / DEPARTEMENTS ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-7xl mx-auto space-y-32">

        <!-- StarTech Software -->
        <div class="grid lg:grid-cols-2 gap-16 items-center animate-fade-up">
          <div class="neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-indigo-600"><iconify-icon icon="lucide:code-2" class="text-8xl"></iconify-icon></div>
          </div>
          <div class="space-y-6">
            <div><span class="text-indigo-600 font-bold uppercase tracking-widest text-sm"><?= t('Département 01') ?></span><h2 class="text-4xl font-bold mt-2 mb-4">StarTech Software</h2><p class="text-slate-600 leading-relaxed text-lg"><?= t('Le département chargé de produire les applications pour tout type d\'environnement (Linux, Windows, Android, iOS).') ?></p></div>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-indigo-500 text-sm"></iconify-icon></div><span class="text-slate-600"><strong><?= t('Mobiles') ?></strong> : <?= t('applications pour les terminaux Android &amp; iOS.') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-indigo-500 text-sm"></iconify-icon></div><span class="text-slate-600"><strong><?= t('Web') ?></strong> : <?= t('applications fonctionnant via un navigateur, sites web inclus.') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-indigo-500 text-sm"></iconify-icon></div><span class="text-slate-600"><strong><?= t('Desktop') ?></strong> : <?= t('applications de bureau installables sur ordinateur.') ?></span></li>
            </ul>
            <a href="<?= page_url('portfolio') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-indigo-600 mt-4"><?= t('Voir nos logiciels') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
        </div>

        <!-- StarTech Network -->
        <div class="grid lg:grid-cols-2 gap-16 items-center animate-fade-up">
          <div class="order-2 lg:order-1 space-y-6">
            <div><span class="text-emerald-600 font-bold uppercase tracking-widest text-sm"><?= t('Département 02') ?></span><h2 class="text-4xl font-bold mt-2 mb-4">StarTech Network</h2><p class="text-slate-600 leading-relaxed text-lg"><?= t('Le département chargé de concevoir des architectures réseaux pour les entreprises et d\'en assurer le fonctionnement.') ?></p></div>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Conception d\'architectures réseaux personnalisées') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Mise en place de services réseaux (téléphonie, mail, internet) et administration (Windows, Linux, Cisco)') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-emerald-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Vidéosurveillance, contrôle d\'accès et audit des systèmes de sécurité') ?></span></li>
            </ul>
            <a href="<?= page_url('contact') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-emerald-600 mt-4"><?= t('Découvrir') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
          <div class="order-1 lg:order-2 neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-emerald-600"><iconify-icon icon="lucide:network" class="text-8xl"></iconify-icon></div>
          </div>
        </div>

        <!-- StarTech Computer -->
        <div class="grid lg:grid-cols-2 gap-16 items-center animate-fade-up">
          <div class="neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-orange-600"><iconify-icon icon="lucide:cpu" class="text-8xl"></iconify-icon></div>
          </div>
          <div class="space-y-6">
            <div><span class="text-orange-600 font-bold uppercase tracking-widest text-sm"><?= t('Département 03') ?></span><h2 class="text-4xl font-bold mt-2 mb-4">StarTech Computer</h2><p class="text-slate-600 leading-relaxed text-lg"><?= t('Des services de maintenance complets pour vos équipements informatiques.') ?></p></div>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon></div><span class="text-slate-600"><strong><?= t('Maintenance hardware') ?></strong> : <?= t('dépannage, montage et démontage d\'équipements informatiques') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon></div><span class="text-slate-600"><strong><?= t('Maintenance software') ?></strong> : <?= t('installation et mise à jour des systèmes d\'exploitation') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-orange-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Gestion des parcs informatiques d\'entreprise') ?></span></li>
            </ul>
            <a href="<?= page_url('contact') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-orange-600 mt-4"><?= t('Découvrir') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
        </div>

        <!-- StarTech Energy -->
        <div class="grid lg:grid-cols-2 gap-16 items-center animate-fade-up">
          <div class="order-2 lg:order-1 space-y-6">
            <div><span class="text-blue-600 font-bold uppercase tracking-widest text-sm"><?= t('Département 04') ?></span><h2 class="text-4xl font-bold mt-2 mb-4">StarTech Energy</h2><p class="text-slate-600 leading-relaxed text-lg"><?= t('Le département révolutionnaire qui exerce principalement dans le domaine des énergies renouvelables.') ?></p></div>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Installation de réseaux électriques grâce aux panneaux solaires') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Maintenance et supervision du réseau électrique') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-blue-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Solutions de domotique et d\'efficacité énergétique') ?></span></li>
            </ul>
            <a href="<?= page_url('contact') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-blue-600 mt-4"><?= t('Découvrir') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
          <div class="order-1 lg:order-2 neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-blue-600"><iconify-icon icon="lucide:sun" class="text-8xl"></iconify-icon></div>
          </div>
        </div>

        <!-- StarTech Training -->
        <div class="grid lg:grid-cols-2 gap-16 items-center animate-fade-up">
          <div class="neu-card p-12 aspect-square flex items-center justify-center">
            <div class="w-48 h-48 neu-inset rounded-full flex items-center justify-center text-purple-600"><iconify-icon icon="lucide:graduation-cap" class="text-8xl"></iconify-icon></div>
          </div>
          <div class="space-y-6">
            <div><span class="text-purple-600 font-bold uppercase tracking-widest text-sm"><?= t('Département 05') ?></span><h2 class="text-4xl font-bold mt-2 mb-4">StarTech Training</h2><p class="text-slate-600 leading-relaxed text-lg"><?= t('L\'Academy chargée d\'effectuer les formations pratiques et innovantes dans les domaines des NTIC.') ?></p></div>
            <ul class="space-y-4">
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Formations pratiques et innovantes dans les NTIC') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Identification des meilleurs apprenants et intégration dans nos projets') ?></span></li>
              <li class="flex items-start gap-4"><div class="w-6 h-6 neu-inset flex items-center justify-center mt-1"><iconify-icon icon="lucide:check" class="text-purple-500 text-sm"></iconify-icon></div><span class="text-slate-600"><?= t('Accompagnement des porteurs de projets qui ont besoin de notre expertise') ?></span></li>
            </ul>
            <a href="<?= page_url('tarifs') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-purple-600 mt-4"><?= t('Voir les tarifs des stages') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></a>
          </div>
        </div>

      </div>
    </section>

    <!-- ===== PROCESSUS ===== -->
    <section class="py-24 px-6">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('Notre Fonctionnement') ?></h2>
          <p class="text-slate-500"><?= t('Des séances de formation et des ateliers pratiques pour acquérir un savoir et une compétence réelle.') ?></p>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
          <div class="text-center space-y-4 animate-fade-up delay-100">
            <div class="w-20 h-20 neu-flat mx-auto flex items-center justify-center rounded-full text-indigo-600 font-bold text-2xl">01</div>
            <h3 class="font-bold"><?= t('Formation') ?></h3><p class="text-sm text-slate-500"><?= t('Acquisition d\'une compétence pratique dans les domaines des NTIC.') ?></p>
          </div>
          <div class="text-center space-y-4 animate-fade-up delay-200">
            <div class="w-20 h-20 neu-flat mx-auto flex items-center justify-center rounded-full text-indigo-600 font-bold text-2xl">02</div>
            <h3 class="font-bold"><?= t('Ateliers pratiques') ?></h3><p class="text-sm text-slate-500"><?= t('Mise en situation réelle et travaux dirigés encadrés.') ?></p>
          </div>
          <div class="text-center space-y-4 animate-fade-up delay-300">
            <div class="w-20 h-20 neu-flat mx-auto flex items-center justify-center rounded-full text-indigo-600 font-bold text-2xl">03</div>
            <h3 class="font-bold"><?= t('Stages de vacances') ?></h3><p class="text-sm text-slate-500"><?= t('Découverte des réalités du monde de l\'entreprise, étudiant ou non.') ?></p>
          </div>
          <div class="text-center space-y-4 animate-fade-up delay-400">
            <div class="w-20 h-20 neu-flat mx-auto flex items-center justify-center rounded-full text-indigo-600 font-bold text-2xl">04</div>
            <h3 class="font-bold"><?= t('Intégration') ?></h3><p class="text-sm text-slate-500"><?= t('Les meilleurs étudiants intègrent nos projets en cours de réalisation.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== FAQ ===== -->
    <section class="py-24 px-6 bg-[#f0f4f8]">
      <div class="max-w-3xl mx-auto space-y-8">
        <div class="text-center mb-12 animate-fade-up">
          <h2 class="text-4xl font-bold mb-4"><?= t('FAQ StarTech Academy') ?></h2>
          <p class="text-slate-500"><?= t('Tout ce que vous devez savoir sur nos départements et formations.') ?></p>
        </div>
        <div class="space-y-4">
          <div class="neu-card p-6">
            <div class="flex justify-between items-center"><h4 class="font-bold"><?= t('Qui peut bénéficier de vos formations ?') ?></h4><iconify-icon icon="lucide:help-circle" class="text-indigo-600"></iconify-icon></div>
            <p class="text-sm text-slate-500 mt-3"><?= t('Toute personne, étudiante ou non, désireuse d\'acquérir un savoir et une compétence réelle dans les domaines des NTIC. Nous organisons également des stages de vacances pour les étudiants.') ?></p>
          </div>
          <div class="neu-card p-6">
            <div class="flex justify-between items-center"><h4 class="font-bold"><?= t('Quels domaines couvrent vos cinq départements ?') ?></h4><iconify-icon icon="lucide:help-circle" class="text-indigo-600"></iconify-icon></div>
            <p class="text-sm text-slate-500 mt-3"><?= t('StarTech Software (développement d\'applications), StarTech Network (réseaux et sécurité), StarTech Computer (maintenance informatique), StarTech Energy (énergies renouvelables) et StarTech Training (formations NTIC).') ?></p>
          </div>
          <div class="neu-card p-6">
            <div class="flex justify-between items-center"><h4 class="font-bold"><?= t('Les meilleurs apprenants sont-ils intégrés dans vos projets ?') ?></h4><iconify-icon icon="lucide:help-circle" class="text-indigo-600"></iconify-icon></div>
            <p class="text-sm text-slate-500 mt-3"><?= t('Oui. À la fin de nos séances de formation, nous identifions les meilleurs apprenants et les intégrons dans nos différents projets en cours de réalisation.') ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-24 px-6">
      <div class="max-w-5xl mx-auto neu-card p-12 text-center bg-indigo-600 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-indigo-600 opacity-90"></div>
        <div class="relative z-10 space-y-8">
          <h2 class="text-4xl font-bold"><?= t('Un besoin logiciel, réseau ou énergétique ?') ?></h2>
          <p class="text-indigo-100 text-lg max-w-2xl mx-auto"><?= t('StarTech Academy : The Future Belongs to Us. Formez-vous ou confiez-nous vos prestations informatiques dès aujourd\'hui.') ?></p>
          <a href="<?= page_url('contact') ?>" class="inline-block bg-white text-indigo-600 px-10 py-5 rounded-2xl font-bold shadow-xl shadow-slate-50 transition-colors"><?= t('Nous contacter') ?></a>
        </div>
      </div>
    </section>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>
