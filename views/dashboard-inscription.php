<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include_once "includes/head.php"; ?>
    <script src="<?= PATH ?>assets/js/dashboard.js?v=3" defer></script>
</head>
<body class="min-h-screen bg-[#e8ecf1]">

<?php include_once "includes/sidebar.php"; ?>
<div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

<div class="lg:pl-72 flex flex-col min-h-screen">
    <?php include_once "includes/header-dashboard.php"; ?>

    <main class="flex-grow px-6 py-10">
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
        <?php if (flash_has('info')): ?>
            <div class="flash-msg mb-6 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-700 animate-fade-up">
                <div class="flex items-center gap-3">
                    <iconify-icon icon="lucide:info" class="text-xl"></iconify-icon>
                    <span class="font-semibold"><?= flash_get('info') ?></span>
                </div>
            </div>
        <?php endif; ?>

        <div class="max-w-4xl">
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Gestion des Utilisateurs Inscrits</h2>
            <p class="text-slate-500 mb-6">
                <?= $isDefaultAdmin
                    ? 'Seule l\'admin par défaut dispose des pouvoirs de modification, bannissement et suppression.'
                    : 'Vous êtes connecté en tant qu\'administrateur standard : les actions sont réservées à l\'admin par défaut.' ?>
            </p>

            <?php if ($isDefaultAdmin): ?>
                <div class="neu-card p-6 mb-8">
                    <h3 class="text-lg font-bold text-slate-800 mb-4">Ajouter un administrateur / utilisateur</h3>
                    <form method="POST" action="<?= PATH ?>?page=dashboard-inscription" class="space-y-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">Email *</label>
                                <input type="email" name="email" required class="input w-full h-14 rounded-2xl p-4" placeholder="email@exemple.com">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-bold text-slate-700">Mot de passe *</label>
                                <input type="password" name="password" required class="input w-full h-14 rounded-2xl p-4" placeholder="8 caractères minimum">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-bold text-slate-700">Rôle</label>
                            <select name="role" class="select w-full h-14 rounded-2xl border-slate-300">
                                <option value="admin">Admin</option>
                                <option value="editor">Éditeur</option>
                            </select>
                        </div>
                        <button type="submit" class="neu-button bg-indigo-600 text-white px-5 py-3 font-bold rounded-2xl flex items-center gap-2 hover:bg-indigo-700">
                            <iconify-icon icon="lucide:user-plus"></iconify-icon> Créer l'utilisateur
                        </button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if (empty($users)): ?>
                <div class="neu-card p-10 text-center text-slate-500">
                    <iconify-icon icon="lucide:users" class="text-5xl text-slate-300 mx-auto mb-3 block"></iconify-icon>
                    <p class="font-medium">Aucun utilisateur inscrit pour le moment.</p>
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($users as $u): ?>
                        <?php $isDefaultUser = ($u['email'] ?? '') === 'admin@startech-academy.com'; ?>
                        <div class="neu-card p-5 flex items-start gap-4">
                            <div class="w-12 h-12 flex-shrink-0 rounded-full neu-inset flex items-center justify-center font-bold text-indigo-600 uppercase">
                                <?= str_secur(mb_strtoupper(mb_substr($u['email'] ?? '?', 0, 1))) ?>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-baseline gap-2 flex-wrap">
                                    <span class="font-bold text-slate-800"><?= str_secur($u['email']) ?></span>
                                </div>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs font-semibold uppercase tracking-widest px-3 py-1 rounded-full <?= ($u['role'] ?? '') === 'admin' ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-100 text-slate-500' ?>">
                                        <?= str_secur($u['role']) ?>
                                    </span>
                                    <?php if ($isDefaultUser): ?>
                                        <span class="text-[10px] font-bold uppercase tracking-widest text-amber-600 bg-amber-50 rounded-full px-3 py-1">Admin par défaut</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs text-slate-400 mt-1">Inscrit le <?= !empty($u['created_at']) ? date('d/m/Y', strtotime($u['created_at'])) : 'N/A' ?></p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <?php if ($isDefaultAdmin && !$isDefaultUser): ?>
                                    <a href="<?= PATH ?>?page=dashboard-inscription&action=modify_password&id=<?= $u['id'] ?>&csrf=<?= csrf_token() ?>"
                                       class="neu-button px-3 py-1.5 text-xs font-bold text-indigo-600" title="Modifier le mot de passe">
                                        <iconify-icon icon="lucide:key-round" class="mr-1"></iconify-icon>Mot de passe
                                    </a>
                                    <a href="<?= PATH ?>?page=dashboard-inscription&ban_user=<?= $u['id'] ?>&csrf=<?= csrf_token() ?>"
                                       class="neu-button px-3 py-1.5 text-xs font-bold text-orange-600" title="Bannir">
                                        <iconify-icon icon="lucide:ban" class="mr-1"></iconify-icon>Bannir
                                    </a>
                                    <form method="POST" action="<?= PATH ?>?page=dashboard-inscription" style="display:inline;"
                                          onsubmit="return confirm('Supprimer ce compte ?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="neu-button px-3 py-1.5 text-xs font-bold text-red-600" title="Supprimer">
                                            <iconify-icon icon="lucide:trash-2" class="mr-1"></iconify-icon>Supprimer
                                        </button>
                                    </form>
                                <?php elseif ($isDefaultUser): ?>
                                    <span class="text-xs text-slate-400 font-medium italic">Protégé</span>
                                <?php else: ?>
                                    <span class="text-xs text-slate-400 font-medium italic">Actions réservées à l'admin par défaut</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
    function openAddModal() {
        // Fonction laissée pour compatibilité si nécessaire
    }
</script>
</body>
</html>
