<?php
/* Page courante : $page est définie par index.php, sinon fallback sur $_GET */
$currentPage = $page ?? ($_GET['page'] ?? 'home');

/* Mapping : les sous-pages remontent vers leur entrée de menu */
$navAliases = [
    'blog-detail' => 'blog',
];
if (isset($navAliases[$currentPage])) {
    $currentPage = $navAliases[$currentPage];
}

$navLinks = [
    'home'     => t('Accueil'),
    'apropos'  => t('À propos'),
    'services' => t('Services'),
    'portfolio' => t('Portfolio'),
    'tarifs'   => t('Tarifs'),
    'blog'     => t('Blog'),
    'contact'  => t('Contact'),
];
$currentLang = current_lang();
$otherLang   = $currentLang === 'fr' ? 'en' : 'fr';
?>
<!-- ===== NAVBAR FIXE ===== -->
<header class="fixed top-0 inset-x-0 z-50 px-6 py-4 navbar-neu">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        <a href="<?= page_url('home') ?>" class="flex items-center gap-2">
            <div class="w-10 h-10 flex items-center justify-center logo-box">
                <img src="<?= PATH ?>assets/img/startech.webp" alt="startech logo" class="w-full h-full">
            </div>
            <span class="text-xl font-bold tracking-tight text-slate-800">StarTech Academy</span>
        </a>

        <nav class="hidden md:flex items-center gap-7 font-medium">
            <?php foreach ($navLinks as $slug => $label): ?>
                <?php if ($currentPage === $slug): ?>
                    <a href="<?= page_url($slug) ?>" class="text-indigo-600 font-semibold transition-colors relative after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-0.5 after:bg-indigo-600 after:rounded-full"><?= $label ?></a>
                <?php else: ?>
                    <a href="<?= page_url($slug) ?>" class="text-slate-600 hover:text-indigo-600 transition-colors"><?= $label ?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-3">
            <!-- Commutateur de langue FR / EN -->
            <div class="hidden sm:flex items-center neu-flat rounded-full p-1 text-xs font-bold">
                <a href="<?= lang_switch_url('fr') ?>" class="px-3 py-1.5 rounded-full <?= $currentLang === 'fr' ? 'bg-indigo-600 text-white' : 'text-slate-500 hover:text-indigo-600' ?>">FR</a>
                <a href="<?= lang_switch_url('en') ?>" class="px-3 py-1.5 rounded-full <?= $currentLang === 'en' ? 'bg-indigo-600 text-white' : 'text-slate-500 hover:text-indigo-600' ?>">EN</a>
            </div>
            <button class="theme-toggle neu-button px-3 py-2.5" aria-label="<?= t('Changer de theme') ?>" title="<?= t('Changer de theme') ?>">
                <iconify-icon icon="lucide:moon" class="theme-icon-moon text-lg"></iconify-icon>
                <iconify-icon icon="lucide:sun" class="theme-icon-sun text-lg hidden"></iconify-icon>
            </button>
            <button class="md:hidden neu-button p-2 mobile-menu-toggle">
                <iconify-icon icon="lucide:menu" class="text-xl"></iconify-icon>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden max-w-7xl mx-auto mt-4 pb-2 space-y-2 font-medium text-slate-700">
        <?php foreach ($navLinks as $slug => $label): ?>
            <?php if ($currentPage === $slug): ?>
                <a href="<?= page_url($slug) ?>" class="block py-2 px-3 rounded-xl bg-indigo-50 text-indigo-600 font-semibold"><?= $label ?></a>
            <?php else: ?>
                <a href="<?= page_url($slug) ?>" class="block py-2 px-3 rounded-xl hover:bg-white/60"><?= $label ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="flex items-center gap-3 pt-2">
            <a href="<?= page_url('connexion') ?>" class="neu-button flex-1 py-2.5 text-center text-sm font-semibold text-indigo-600"><?= t('Connexion') ?></a>
            <div class="flex items-center neu-flat rounded-full p-1 text-xs font-bold">
                <a href="<?= lang_switch_url('fr') ?>" class="px-3 py-1.5 rounded-full <?= $currentLang === 'fr' ? 'bg-indigo-600 text-white' : 'text-slate-500' ?>">FR</a>
                <a href="<?= lang_switch_url('en') ?>" class="px-3 py-1.5 rounded-full <?= $currentLang === 'en' ? 'bg-indigo-600 text-white' : 'text-slate-500' ?>">EN</a>
            </div>
        </div>
    </div>
</header>
