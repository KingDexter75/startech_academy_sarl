<!-- ===== FOOTER ===== -->
<footer class="py-16 px-6 bg-[#e8ecf1] border-t border-slate-200">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center gap-10">
            <a href="<?= page_url('home') ?>" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-[#e8ecf1] shadow-[10px_10px_20px_#b8bec9,-10px_-10px_20px_#ffffff] rounded-[20px] flex items-center justify-center">
                    <img src="<?= PATH ?>assets/img/startech.webp" alt="startech logo" class="w-full h-full">
                </div>
                <span class="text-xl font-bold tracking-tight text-slate-800">StarTech Academy</span>
            </a>
            <div class="flex flex-wrap gap-8 text-sm font-medium">
                <a href="<?= page_url('home') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Accueil') ?></a>
                <a href="<?= page_url('apropos') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('À propos') ?></a>
                <a href="<?= page_url('services') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Services') ?></a>
                <a href="<?= page_url('portfolio') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Portfolio') ?></a>
                <a href="<?= page_url('tarifs') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Tarifs') ?></a>
                <a href="<?= page_url('blog') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Blog') ?></a>
                <a href="<?= page_url('contact') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Contact') ?></a>
                <a href="<?= page_url('connexion') ?>" class="text-slate-500 hover:text-indigo-600 transition-colors"><?= t('Connexion') ?></a>
            </div>
        </div>
        <div class="mt-12 pt-8 border-t border-slate-200 text-center text-slate-400 text-sm">© 2026 StarTech Academy. <?= t('Tous droits réservés.') ?></div>
    </div>
</footer>
