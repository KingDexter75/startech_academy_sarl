<header class="sticky top-0 z-20 navbar-neu px-6 py-4 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <button class="sidebar-toggle neu-button p-2 md:hidden lg:hidden" aria-label="Ouvrir le menu" type="button">
            <iconify-icon icon="lucide:menu" class="text-xl"></iconify-icon>
        </button>
        <div>
            <h1 class="font-bold text-lg text-slate-800 leading-tight">Tableau de bord</h1>
            <p class="text-xs text-slate-400">Administration de StarTech Academy</p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <button class="theme-toggle neu-button px-3 py-2.5" aria-label="Changer de theme" title="Changer de theme">
            <iconify-icon icon="lucide:moon" class="theme-icon-moon text-lg"></iconify-icon>
            <iconify-icon icon="lucide:sun" class="theme-icon-sun text-lg hidden"></iconify-icon>
        </button>
        <a href="<?= PATH ?>?page=dashboard&action=logout&csrf=<?= csrf_token() ?>" class="neu-button px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50" title="Deconnexion">
            <iconify-icon icon="lucide:log-out" class="text-lg mr-1"></iconify-icon> Déconnexion
        </a>
    </div>
</header>