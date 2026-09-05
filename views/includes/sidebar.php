<?php $current = $_GET['page'] ?? 'dashboard'; ?>
<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-300 sidebar-panel flex flex-col">
    <div class="px-6 py-6 flex items-center gap-3">
        <div class="w-10 h-10 logo-box flex items-center justify-center">
            <img src="<?= PATH ?>assets/img/startech.webp" alt="startech logo" class="w-full h-full">
        </div>
        <div>
            <div class="font-bold text-slate-800 leading-tight">StarTech Academy</div>
            <div class="text-xs text-slate-400 font-medium">Espace Admin</div>
        </div>
    </div>
    <nav class="px-4 mt-2 space-y-1 flex-1">
        <a href="<?= PATH ?>?page=dashboard" class="sidebar-link <?= in_array($current, ['dashboard']) ? 'active' : '' ?>"><iconify-icon icon="lucide:layout-dashboard" class="text-lg"></iconify-icon> Dashboard</a>
        <a href="<?= PATH ?>?page=dashboard-hero" class="sidebar-link <?= in_array($current, ['dashboard-hero']) ? 'active' : '' ?>"><iconify-icon icon="lucide:image" class="text-lg"></iconify-icon> Images Hero</a>
        <a href="<?= PATH ?>?page=dashboard-portfolio" class="sidebar-link <?= in_array($current, ['dashboard-portfolio']) ? 'active' : '' ?>"><iconify-icon icon="lucide:folder-open" class="text-lg"></iconify-icon> Portfolios</a>
        <a href="<?= PATH ?>?page=dashboard-blog" class="sidebar-link <?= in_array($current, ['dashboard-blog', 'dashboard-blog-add']) ? 'active' : '' ?>"><iconify-icon icon="lucide:newspaper" class="text-lg"></iconify-icon> Blog</a>
        <a href="<?= PATH ?>?page=dashboard-equipe" class="sidebar-link <?= in_array($current, ['dashboard-equipe']) ? 'active' : '' ?>"><iconify-icon icon="lucide:users" class="text-lg"></iconify-icon> Équipe</a>
        <a href="<?= PATH ?>?page=dashboard-commentaires" class="sidebar-link <?= in_array($current, ['dashboard-commentaires']) ? 'active' : '' ?>"><iconify-icon icon="lucide:message-square" class="text-lg"></iconify-icon> Commentaires</a>
        <a href="<?= PATH ?>?page=dashboard-inscription" class="sidebar-link <?= in_array($current, ['dashboard-inscription']) ? 'active' : '' ?>"><iconify-icon icon="lucide:user-plus" class="text-lg"></iconify-icon> Inscription</a>
    </nav>
    <div class="px-4 pb-6 space-y-1">
        <a href="<?= PATH ?>?page=home" class="sidebar-link"><iconify-icon icon="lucide:external-link" class="text-lg"></iconify-icon> Voir le site</a>
        <a href="<?= PATH ?>?page=dashboard&action=logout&csrf=<?= csrf_token() ?>" class="sidebar-link !text-red-600 hover:!bg-red-50"><iconify-icon icon="lucide:log-out" class="text-lg"></iconify-icon> Déconnexion</a>
    </div>
</aside>
