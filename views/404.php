<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
</head>
<body class="min-h-screen flex flex-col bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main class="flex-grow px-6 py-12 lg:py-24">
    <div class="max-w-3xl mx-auto text-center animate-fade-up">
      <div class="neu-flat w-24 h-24 mx-auto mb-10 flex items-center justify-center text-indigo-600">
        <iconify-icon icon="lucide:map-pin-off" class="text-5xl"></iconify-icon>
      </div>
      <h1 class="text-7xl lg:text-9xl font-bold text-slate-900 mb-4">404</h1>
      <p class="text-indigo-600 font-bold tracking-widest uppercase text-sm mb-6"><?= t('Page introuvable') ?></p>
      <p class="text-slate-500 text-lg max-w-xl mx-auto mb-10">
        <?= t('La page que vous recherchez n\'existe pas, a été déplacée ou est temporairement indisponible. Retournez à l\'accueil pour continuer votre navigation.') ?>
      </p>
      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="<?= page_url('home') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl transition-all hover:bg-indigo-700">
          <iconify-icon icon="lucide:home"></iconify-icon> <?= t('Retour à l\'accueil') ?>
        </a>
        <a href="<?= page_url('contact') ?>" class="neu-button inline-flex items-center gap-2 px-8 py-4 font-bold text-indigo-600">
          <iconify-icon icon="lucide:mail"></iconify-icon> <?= t('Nous contacter') ?>
        </a>
      </div>
    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <?php include_once "includes/footer.php"; ?>
</body>
</html>
