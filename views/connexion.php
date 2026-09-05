<!DOCTYPE html>
<html lang="<?= current_lang() ?>" class="scroll-smooth">
<head>
  <?php include_once "includes/head.php"; ?>
</head>
<body class="min-h-screen bg-[#e8ecf1] with-navbar">

  <!-- ===== NAVBAR FIXE ===== -->
  <?php include_once "includes/header.php"; ?>

  <main class="py-12 px-6">
    <div class="max-w-md mx-auto">
      <div class="text-center mb-10 animate-fade-up">
        <div class="w-16 h-16 neu-flat mx-auto flex items-center justify-center text-indigo-600 mb-6"><iconify-icon icon="lucide:log-in" class="text-3xl"></iconify-icon></div>
        <h1 class="text-4xl font-bold text-slate-900 mb-3"><?= t('Bon retour !') ?></h1>
        <p class="text-slate-500"><?= t('Connectez-vous pour accéder à votre tableau de bord.') ?></p>
      </div>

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

      <div class="neu-card p-8 md:p-10 animate-fade-up delay-100">
        <form method="POST" action="<?= page_url('connexion') ?>" id="login-form">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="login">
          
          <div class="space-y-2">
            <label class="block text-sm font-bold text-slate-700"><?= t('Adresse email') ?></label>
            <input type="email" name="email" required placeholder="jean@email.com" class="input w-full h-14 rounded-2xl px-5">
          </div>
          <div class="space-y-2 mt-6">
            <div class="flex justify-between items-center">
              <label class="block text-sm font-bold text-slate-700"><?= t('Mot de passe') ?></label>
            </div>
            <input type="password" name="password" required placeholder="••••••••" class="input w-full h-14 rounded-2xl px-5">
          </div>
          <label class="flex items-center gap-3 mt-6 cursor-pointer text-sm text-slate-500">
            <input type="checkbox" name="remember" class="checkbox checkbox-sm border-slate-300">
            <span><?= t('Se souvenir de moi') ?></span>
          </label>
          <button type="submit" class="neu-button w-full py-4 mt-8 bg-indigo-600 text-white font-bold text-lg rounded-2xl flex items-center justify-center gap-3 hover:bg-indigo-700"><?= t('Se connecter') ?> <iconify-icon icon="lucide:arrow-right"></iconify-icon></button>
        </form>

      </div>
    </div>
  </main>

</body>
</html>