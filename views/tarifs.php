<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main class="py-16 px-6">
    <div class="max-w-7xl mx-auto text-center mb-16 animate-fade-up">
      <span class="px-4 py-1.5 neu-inset text-xs font-bold uppercase tracking-widest text-indigo-600 mb-6 inline-block"><?= t('Excellence & Innovation Technologique') ?></span>
      <h1 class="text-4xl md:text-6xl font-bold mb-6 text-slate-900"><?= t('Tarifs des Stages') ?></h1>
      <p class="text-lg text-slate-500 max-w-2xl mx-auto"><?= t('Des tarifs simples et accessibles pour chaque stage de StarTech Academy. Effectuez votre stage et maîtrisez les technologies, avec une attestation de fin de stage à la clé.') ?></p>
    </div>

    <!-- ===== CARTES STAGES ===== -->
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-8 mb-32 animate-fade-up delay-100">
      <div class="neu-card p-10 flex flex-col h-full">
        <div class="mb-8">
          <h3 class="text-lg font-bold text-slate-400 mb-2 uppercase tracking-widest"><?= t('StarTech Software · Génie Logiciel') ?></h3>
          <div class="text-5xl font-bold text-slate-800">35 000 <span class="text-xl text-slate-400 font-semibold">FCFA</span></div>
          <p class="mt-4 text-sm text-slate-500"><?= t('Devenez développeur d\'applications : conception, algorithmique, bases de données et développement web, mobile et desktop.') ?></p>
        </div>
        <ul class="space-y-4 mb-10 flex-grow">
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Stage pour étudiants en génie logiciel') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Projets pratiques encadrés') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Attestation de fin de stage') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Ateliers de veille technologique') ?></li>
        </ul>
        <a href="<?= page_url('inscription') ?>" class="neu-button w-full py-4 text-center font-bold text-indigo-600"><?= t('S\'inscrire maintenant') ?></a>
      </div>

      <div class="neu-card p-10 flex flex-col h-full pricing-popular relative z-10">
        <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-indigo-600 text-white px-6 py-1.5 rounded-full text-xs font-bold tracking-widest">POPULAIRE</div>
        <div class="mb-8">
          <h3 class="text-lg font-bold text-indigo-600 mb-2 uppercase tracking-widest"><?= t('StarTech Network · Réseaux & Sécurité') ?></h3>
          <div class="text-5xl font-bold text-slate-800">40 000 <span class="text-xl text-slate-400 font-semibold">FCFA</span></div>
          <p class="mt-4 text-sm text-slate-500"><?= t('Maîtrisez l\'infrastructure réseau : routage, administration des systèmes, vidéosurveillance et sécurité.') ?></p>
        </div>
        <ul class="space-y-4 mb-10 flex-grow">
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Stage pour étudiants en réseaux') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Laboratoires pratiques & simulations') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Attestation de fin de stage') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Ateliers de veille technologique') ?></li>
        </ul>
        <a href="<?= page_url('inscription') ?>" class="neu-button w-full py-4 text-center font-bold bg-indigo-600 text-white hover:bg-indigo-700"><?= t('S\'inscrire maintenant') ?></a>
      </div>

      <div class="neu-card p-10 flex flex-col h-full">
        <div class="mb-8">
          <h3 class="text-lg font-bold text-slate-400 mb-2 uppercase tracking-widest"><?= t('StarTech Computer · Maintenance') ?></h3>
          <div class="text-5xl font-bold text-slate-800">40 000 <span class="text-xl text-slate-400 font-semibold">FCFA</span></div>
          <p class="mt-4 text-sm text-slate-500"><?= t('Devenez expert en maintenance : matériel, systèmes d\'exploitation et dépannage.') ?></p>
        </div>
        <ul class="space-y-4 mb-10 flex-grow">
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Stage pour étudiants en maintenance') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Ateliers pratiques de dépannage') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Attestation de fin de stage') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Ateliers de veille technologique') ?></li>
        </ul>
        <a href="<?= page_url('inscription') ?>" class="neu-button w-full py-4 text-center font-bold text-slate-800"><?= t('S\'inscrire maintenant') ?></a>
      </div>

      <div class="neu-card p-10 flex flex-col h-full">
        <div class="mb-8">
          <h3 class="text-lg font-bold text-slate-400 mb-2 uppercase tracking-widest"><?= t('Télécommunications') ?></h3>
          <div class="text-5xl font-bold text-slate-800">40 000 <span class="text-xl text-slate-400 font-semibold">FCFA</span></div>
          <p class="mt-4 text-sm text-slate-500"><?= t('Spécialisez-vous dans les systèmes de transmission, les technologies de communication et la domotique.') ?></p>
        </div>
        <ul class="space-y-4 mb-10 flex-grow">
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Stage pour étudiants en télécommunications') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Réseaux mobiles & transmission') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Attestation de fin de stage') ?></li>
          <li class="flex items-center gap-3 text-slate-600"><iconify-icon icon="lucide:check-circle-2" class="text-indigo-500 text-xl"></iconify-icon> <?= t('Ateliers de veille technologique') ?></li>
        </ul>
        <a href="<?= page_url('inscription') ?>" class="neu-button w-full py-4 text-center font-bold text-slate-800"><?= t('S\'inscrire maintenant') ?></a>
      </div>

    </div>

    <!-- ===== FAQ ===== -->
    <div class="max-w-4xl mx-auto animate-fade-up delay-300">
      <div class="text-center mb-12"><h2 class="text-3xl font-bold"><?= t('Questions Fréquentes') ?></h2></div>
      <div class="space-y-6">
        <div class="neu-card p-6">
          <div class="flex justify-between items-center">
            <h4 class="font-bold text-slate-800"><?= t('Qui peut effectuer un stage ?') ?></h4>
          </div>
          <p class="mt-4 text-slate-500"><?= t('Tout étudiant désireux d\'effectuer un stage en génie logiciel, réseaux, télécommunications ou maintenance informatique peut s\'inscrire. Aucun prérequis spécifique n\'est exigé.') ?></p>
        </div>
        <div class="neu-card p-6">
          <div class="flex justify-between items-center">
            <h4 class="font-bold text-slate-800"><?= t('Les stages sont-ils certifiés ?') ?></h4>
          </div>
          <p class="mt-4 text-slate-500"><?= t('Oui, chaque stage est sanctionné par une attestation de fin de stage délivrée par StarTech Academy.') ?></p>
        </div>
        <div class="neu-card p-6">
          <div class="flex justify-between items-center">
            <h4 class="font-bold text-slate-800"><?= t('Comment s\'effectue le paiement ?') ?></h4>
          </div>
          <p class="mt-4 text-slate-500"><?= t('Le paiement se fait directement à l\'inscription. Contactez-nous via WhatsApp ou via le formulaire de contact pour connaître les modalités.') ?></p>
        </div>
      </div>
    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>
