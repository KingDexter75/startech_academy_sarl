<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include_once "includes/head.php"; ?>
    <style>
      .article-content h2 { font-size: 1.35rem; font-weight: 700; color: #1e293b; margin: 1.25rem 0 .6rem; }
      .article-content h3 { font-size: 1.15rem; font-weight: 700; color: #1e293b; margin: 1rem 0 .5rem; }
      .article-content p { margin: .65rem 0; }
      .article-content ul { list-style: disc; padding-left: 1.4rem; }
      .article-content ol { list-style: decimal; padding-left: 1.4rem; }
      .article-content blockquote { border-left: 4px solid #4f46e5; padding: .75rem 1rem; background: rgba(79,70,229,.06); border-radius: .6rem; font-style: italic; }
      .article-content a { color: #4f46e5; text-decoration: underline; }

      /* ----- Editeur WYSIWYG ----- */
      #blog-editor {
        min-height: 22rem;
        max-height: 34rem;
        overflow-y: auto;
        outline: none;
        background: var(--neu-bg);
        box-shadow: inset 4px 4px 8px var(--neu-shadow), inset -4px -4px 8px var(--neu-light);
        border-radius: 1rem;
        padding: 1.25rem;
        font-size: .925rem;
        line-height: 1.7;
        color: #334155;
      }
      #blog-editor:empty::before {
        content: attr(data-placeholder);
        color: #94a3b8;
      }
      .editor-btn {
        min-width: 2.4rem;
        height: 2.4rem;
        border-radius: .7rem;
        background: var(--neu-bg);
        box-shadow: 3px 3px 6px var(--neu-shadow), -3px -3px 6px var(--neu-light);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .85rem;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all .15s ease;
        user-select: none;
      }
      .editor-btn:hover { color: #4f46e5; }
      .editor-btn.active {
        box-shadow: inset 3px 3px 6px var(--neu-shadow), inset -3px -3px 6px var(--neu-light);
        color: #4f46e5;
      }

      /* ----- Etapes du formulaire progressif ----- */
      .step-dot {
        width: 2.4rem;
        height: 2.4rem;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: .85rem;
        background: var(--neu-bg);
        box-shadow: 3px 3px 6px var(--neu-shadow), -3px -3px 6px var(--neu-light);
        color: #94a3b8;
        flex-shrink: 0;
        transition: all .3s ease;
      }
      .step-dot.current { color: #fff; background: #4f46e5; box-shadow: 0 6px 14px rgba(79,70,229,.35); }
      .step-dot.done { color: #059669; }
    </style>
</head>
<body class="min-h-screen bg-[#e8ecf1]">

  <?php include_once "includes/sidebar.php"; ?>
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

  <div class="lg:pl-72 min-h-screen flex flex-col">
      <?php include_once "includes/header-dashboard.php"; ?>

    <main class="flex-grow px-6 py-10">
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

      <form method="POST" action="<?= PATH ?>?page=dashboard-blog-add" enctype="multipart/form-data" id="blog-form" class="max-w-4xl mx-auto">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= isset($editItem) ? $editItem['id'] : '' ?>">
        <textarea name="content" id="blog-content" class="hidden"><?= htmlspecialchars($editItem['content'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>

        <!-- ===== EN-TETE ===== -->
        <div class="flex items-center justify-between mb-8">
          <h2 class="text-xl font-bold"><?= isset($editItem) ? 'Modifier l\'article' : 'Rédiger un article' ?></h2>
          <a href="<?= PATH ?>?page=dashboard-blog" class="neu-button px-4 py-2.5 text-sm font-bold text-slate-600">Retour à la liste</a>
        </div>

        <div class="neu-card p-8 md:p-10">

          <!-- ===== BARRE DE PROGRESSION ===== -->
          <div class="mb-10">
            <div class="flex items-center justify-between mb-3">
              <span id="progress-label" class="text-sm font-bold text-indigo-600">Étape 1 sur 3 · Informations</span>
              <span id="progress-pct" class="text-sm font-bold text-slate-400">0%</span>
            </div>
            <div class="h-2.5 rounded-full overflow-hidden" style="background: rgba(148,163,184,.25);">
              <div id="progress-bar" class="h-full rounded-full bg-indigo-600 transition-all duration-500 ease-out" style="width: 0%;"></div>
            </div>
            <div class="flex items-start justify-between mt-5 px-2">
              <div class="flex items-center gap-3">
                <div class="step-dot current" data-step-dot="1"><span data-n="1">1</span><iconify-icon icon="lucide:check" data-c="1" class="hidden text-lg"></iconify-icon></div>
                <div class="text-xs font-bold text-slate-600">Informations<div class="font-medium text-slate-400 normal-case">Titre, catégorie</div></div>
              </div>
              <div class="flex items-center gap-3">
                <div class="step-dot" data-step-dot="2"><span data-n="2">2</span><iconify-icon icon="lucide:check" data-c="2" class="hidden text-lg"></iconify-icon></div>
                <div class="text-xs font-bold text-slate-600">Couverture &amp; extrait<div class="font-medium text-slate-400 normal-case">Image, résumé</div></div>
              </div>
              <div class="flex items-center gap-3">
                <div class="step-dot" data-step-dot="3"><span data-n="3">3</span><iconify-icon icon="lucide:check" data-c="3" class="hidden text-lg"></iconify-icon></div>
                <div class="text-xs font-bold text-slate-600">Contenu<div class="font-medium text-slate-400 normal-case">Rédaction</div></div>
              </div>
            </div>
          </div>

          <!-- ===== ETAPE 1 : INFORMATIONS ===== -->
          <div class="step-panel" data-step="1">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Titre de l'article *</label>
              <input type="text" name="title" id="blog-title" maxlength="255" value="<?= str_secur($editItem['title'] ?? '') ?>" placeholder="Ex : Les fondamentaux de la sécurité réseau" class="input w-full h-14 rounded-2xl p-4">
              <p id="title-error" class="text-xs font-semibold text-red-600 hidden">Le titre est obligatoire pour continuer.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-4 mt-6">
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Catégorie</label>
                <select name="category" class="select w-full h-14 rounded-2xl px-4">
                  <?php foreach (['NTIC', 'Cybersécurité', 'Réseaux', 'Logiciels', 'Carrière', 'E-learning', 'Veille'] as $cat): ?>
                    <option value="<?= $cat ?>" <?= ($editItem['category'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Auteur</label>
                <input type="text" name="author" maxlength="191" value="<?= str_secur($editItem['author'] ?? 'StarTech Academy') ?>" placeholder="StarTech Academy" class="input w-full h-14 rounded-2xl p-4">
              </div>
              <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Date de publication</label>
                <input type="date" name="published_at" value="<?= isset($editItem) ? substr($editItem['published_at'], 0, 10) : date('Y-m-d') ?>" class="input w-full h-14 rounded-2xl p-4">
              </div>
            </div>
          </div>

          <!-- ===== ETAPE 2 : COUVERTURE & EXTRAIT ===== -->
          <div class="step-panel hidden" data-step="2">
            <div class="space-y-2">
              <label class="block text-sm font-bold text-slate-700">Image de couverture</label>
              <div id="cover-preview" class="w-full h-52 neu-inset rounded-2xl overflow-hidden flex items-center justify-center bg-slate-200">
                <?php if (!empty($editItem['cover'])): ?>
                  <img src="<?= PATH . $editItem['cover'] ?>" alt="Couverture actuelle" class="w-full h-full object-cover">
                <?php else: ?>
                  <iconify-icon icon="lucide:image" class="text-4xl text-slate-400"></iconify-icon>
                <?php endif; ?>
              </div>
              <label class="flex items-center justify-center gap-2 neu-button py-3 text-sm font-bold text-indigo-600 cursor-pointer">
                <iconify-icon icon="lucide:upload"></iconify-icon> Choisir une image
                <input type="file" name="cover" id="blog-cover" accept="image/jpeg,image/png,image/webp" class="hidden">
              </label>
              <p class="text-xs text-slate-400">JPG, PNG ou WebP — max 2 Mo.</p>
            </div>

            <div class="space-y-2 mt-6">
              <label class="block text-sm font-bold text-slate-700">Extrait (résumé affiché dans les listes)</label>
              <textarea name="excerpt" rows="3" placeholder="Un court résumé de l'article..." class="textarea w-full rounded-2xl p-4"><?= str_secur($editItem['excerpt'] ?? '') ?></textarea>
            </div>
          </div>

          <!-- ===== ETAPE 3 : CONTENU AVEC MISE EN FORME ===== -->
          <div class="step-panel hidden" data-step="3">
            <label class="block text-sm font-bold text-slate-700 mb-3">Contenu de l'article</label>

            <!-- Barre d'outils de mise en forme -->
            <div class="flex flex-wrap gap-2 mb-3 p-2.5 rounded-2xl" style="background: rgba(148,163,184,.12);">
              <button type="button" class="editor-btn" data-cmd="bold" onmousedown="event.preventDefault()" title="Gras (Ctrl+B)"><iconify-icon icon="lucide:bold"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="italic" onmousedown="event.preventDefault()" title="Italique (Ctrl+I)"><iconify-icon icon="lucide:italic"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="underline" onmousedown="event.preventDefault()" title="Souligné (Ctrl+U)"><iconify-icon icon="lucide:underline"></iconify-icon></button>
              <span class="w-px self-stretch my-1 bg-slate-300"></span>
              <button type="button" class="editor-btn" data-block="h2" onmousedown="event.preventDefault()" title="Titre section">H2</button>
              <button type="button" class="editor-btn" data-block="h3" onmousedown="event.preventDefault()" title="Sous-titre">H3</button>
              <button type="button" class="editor-btn" data-block="p" onmousedown="event.preventDefault()" title="Paragraphe"><iconify-icon icon="lucide:pilcrow"></iconify-icon></button>
              <span class="w-px self-stretch my-1 bg-slate-300"></span>
              <button type="button" class="editor-btn" data-cmd="insertUnorderedList" onmousedown="event.preventDefault()" title="Liste à puces"><iconify-icon icon="lucide:list"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="insertOrderedList" onmousedown="event.preventDefault()" title="Liste numérotée"><iconify-icon icon="lucide:list-ordered"></iconify-icon></button>
              <button type="button" class="editor-btn" data-block="blockquote" onmousedown="event.preventDefault()" title="Citation"><iconify-icon icon="lucide:quote"></iconify-icon></button>
              <span class="w-px self-stretch my-1 bg-slate-300"></span>
              <button type="button" class="editor-btn" id="btn-link" onmousedown="event.preventDefault()" title="Insérer un lien"><iconify-icon icon="lucide:link"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="removeFormat" onmousedown="event.preventDefault()" title="Effacer la mise en forme"><iconify-icon icon="lucide:eraser"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="undo" onmousedown="event.preventDefault()" title="Annuler (Ctrl+Z)"><iconify-icon icon="lucide:undo-2"></iconify-icon></button>
              <button type="button" class="editor-btn" data-cmd="redo" onmousedown="event.preventDefault()" title="Rétablir (Ctrl+Y)"><iconify-icon icon="lucide:redo-2"></iconify-icon></button>
            </div>

            <!-- Zone d'edition -->
            <div id="blog-editor" contenteditable="true" data-placeholder="Rédigez votre article ici... Utilisez les boutons ci-dessus pour mettre en forme le texte." class="article-content"><?= $editItem['content'] ?? '' ?></div>
            <p class="text-xs text-slate-400 mt-2">Le contenu est nettoyé automatiquement à l'enregistrement (balises autorisées : p, h2, h3, u, listes, citation, liens).</p>
          </div>

          <!-- ===== NAVIGATION ENTRE ETAPES ===== -->
          <div class="flex items-center gap-3 pt-8 mt-8 border-t border-slate-200/60">
            <button type="button" id="btn-prev" class="neu-button px-6 py-4 font-bold text-slate-600 hidden">Retour</button>
            <button type="button" id="btn-next" class="neu-button flex-1 py-4 bg-indigo-600 text-white font-bold rounded-2xl flex items-center justify-center gap-2 hover:bg-indigo-700">
              Étape suivante <iconify-icon icon="lucide:arrow-right"></iconify-icon>
            </button>
            <button type="submit" id="btn-submit" class="neu-button flex-1 py-4 bg-emerald-600 text-white font-bold rounded-2xl items-center justify-center gap-2 hover:bg-emerald-700 hidden">
              <iconify-icon icon="lucide:send"></iconify-icon> <?= isset($editItem) ? 'Enregistrer les modifications' : 'Publier l\'article' ?>
            </button>
          </div>
        </div>
      </form>
    </main>
  </div>

  <script>
    var TOTAL_STEPS = 3;
    var currentStep = 1;

    var progressBar   = document.getElementById('progress-bar');
    var progressPct   = document.getElementById('progress-pct');
    var progressLabel = document.getElementById('progress-label');
    var btnPrev       = document.getElementById('btn-prev');
    var btnNext       = document.getElementById('btn-next');
    var btnSubmit     = document.getElementById('btn-submit');
    var labels        = ['Informations', 'Couverture & extrait', 'Contenu'];

    function showStep(n) {
      currentStep = n;

      document.querySelectorAll('.step-panel').forEach(function (panel) {
        panel.classList.toggle('hidden', parseInt(panel.dataset.step, 10) !== n);
      });

      document.querySelectorAll('[data-step-dot]').forEach(function (dot) {
        var i = parseInt(dot.dataset.stepDot, 10);
        dot.classList.toggle('current', i === n);
        dot.classList.toggle('done', i < n);
        dot.querySelector('[data-n]').classList.toggle('hidden', i <= n);
        dot.querySelector('[data-c]').classList.toggle('hidden', i > n);
      });

      progressBar.style.width = Math.round(((n - 1) / TOTAL_STEPS) * 100) + '%';
      progressPct.textContent = Math.round(((n - 1) / TOTAL_STEPS) * 100) + '%';
      progressLabel.textContent = 'Étape ' + n + ' sur ' + TOTAL_STEPS + ' · ' + labels[n - 1];

      btnPrev.classList.toggle('hidden', n === 1);
      btnNext.classList.toggle('hidden', n === TOTAL_STEPS);
      btnSubmit.classList.toggle('hidden', n !== TOTAL_STEPS);
      btnSubmit.classList.toggle('flex', n === TOTAL_STEPS);

      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    btnPrev.addEventListener('click', function () {
      if (currentStep > 1) showStep(currentStep - 1);
    });

    btnNext.addEventListener('click', function () {
      if (currentStep === 1) {
        var title = document.getElementById('blog-title').value.trim();
        if (!title) {
          document.getElementById('title-error').classList.remove('hidden');
          document.getElementById('blog-title').focus();
          return;
        }
        document.getElementById('title-error').classList.add('hidden');
      }
      if (currentStep < TOTAL_STEPS) showStep(currentStep + 1);
    });

    document.getElementById('blog-title').addEventListener('input', function () {
      document.getElementById('title-error').classList.add('hidden');
    });

    /* ----- Synchronisation editeur -> champ cache avant envoi ----- */
    document.getElementById('blog-form').addEventListener('submit', function () {
      document.getElementById('blog-content').value = document.getElementById('blog-editor').innerHTML;
    });

    /* ----- Editeur WYSIWYG ----- */
    var editor = document.getElementById('blog-editor');

    function exec(cmd) {
      editor.focus();
      document.execCommand(cmd, false, null);
      refreshToolbar();
    }

    function formatBlock(tag) {
      editor.focus();
      document.execCommand('formatBlock', false, tag);
      refreshToolbar();
    }

    document.querySelectorAll('.editor-btn[data-cmd]').forEach(function (btn) {
      btn.addEventListener('click', function () { exec(btn.dataset.cmd); });
    });
    document.querySelectorAll('.editor-btn[data-block]').forEach(function (btn) {
      btn.addEventListener('click', function () { formatBlock(btn.dataset.block); });
    });

    document.getElementById('btn-link').addEventListener('click', function () {
      var sel = window.getSelection();
      if (!sel || sel.isCollapsed || sel.toString().length === 0) {
        alert('Sélectionnez d\'abord le texte à transformer en lien.');
        return;
      }
      var url = prompt('Adresse du lien (https://...) :', 'https://');
      if (url && url !== 'https://') {
        editor.focus();
        document.execCommand('createLink', false, url);
      }
    });

    /* Etat actif des boutons selon la selection */
    function refreshToolbar() {
      ['bold', 'italic', 'underline'].forEach(function (cmd) {
        var btn = document.querySelector('.editor-btn[data-cmd="' + cmd + '"]');
        if (btn) btn.classList.toggle('active', document.queryCommandState(cmd));
      });
      try {
        var block = (document.queryCommandValue('formatBlock') || '').toLowerCase();
        document.querySelectorAll('.editor-btn[data-block]').forEach(function (btn) {
          btn.classList.toggle('active', btn.dataset.block === block);
        });
      } catch (e) {}
    }
    editor.addEventListener('keyup', refreshToolbar);
    editor.addEventListener('mouseup', refreshToolbar);
    editor.addEventListener('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        e.preventDefault();
        if (currentStep < TOTAL_STEPS) btnNext.click(); else btnSubmit.click();
      }
    });

    /* ----- Apercu de la couverture ----- */
    document.getElementById('blog-cover').addEventListener('change', function () {
      var file = this.files && this.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) {
        dashToast('Fichier trop volumineux (max 2 Mo).', 'error');
        this.value = '';
        return;
      }
      var reader = new FileReader();
      reader.onload = function (e) {
        document.getElementById('cover-preview').innerHTML =
          '<img src="' + e.target.result + '" alt="Aperçu" class="w-full h-full object-cover">';
      };
      reader.readAsDataURL(file);
    });

    /* Initialisation */
    showStep(1);
  </script>
</body>
</html>
