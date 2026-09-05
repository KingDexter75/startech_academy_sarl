/* ============================================================
   StarTech Academy - Dashboard
   Helpers partages (stockage localStorage, utils, toast)
   ============================================================ */

var DASH_KEYS = {
  hero: 'startech-hero-images',
  portfolio: 'startech-portfolios',
  blog: 'startech-blogs',
  equipe: 'startech-equipe',
  commentaires: 'startech-commentaires'
};

/* Lire une liste depuis le stockage local */
function dashGet(key, fallback) {
  try {
    var raw = localStorage.getItem(DASH_KEYS[key] || key);
    if (!raw) return fallback || [];
    var data = JSON.parse(raw);
    return Array.isArray(data) ? data : (fallback || []);
  } catch (e) {
    return fallback || [];
  }
}

/* Ecrire une liste dans le stockage local */
function dashSet(key, data) {
  try {
    localStorage.setItem(DASH_KEYS[key] || key, JSON.stringify(data));
    return true;
  } catch (e) {
    return false;
  }
}

/* Identifiant unique */
function dashUid(prefix) {
  return (prefix || 'item') + '-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2, 7);
}

/* Echapper le HTML */
function dashEsc(str) {
  return String(str == null ? '' : str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

/* Notification temporaire */
function dashToast(message, type) {
  type = type || 'success';
  var colors = { success: '#059669', error: '#dc2626', info: '#4f46e5' };
  var el = document.createElement('div');
  el.setAttribute('role', 'status');
  el.style.cssText = 'position:fixed;top:18px;right:18px;z-index:9999;background:' +
    (colors[type] || colors.success) +
    ';color:#fff;padding:12px 20px;border-radius:12px;font-weight:600;font-size:14px;' +
    'box-shadow:0 10px 25px rgba(0,0,0,.25);opacity:0;transform:translateY(-10px);transition:all .3s ease;max-width:340px;';
  el.textContent = message;
  document.body.appendChild(el);
  requestAnimationFrame(function () {
    el.style.opacity = '1';
    el.style.transform = 'translateY(0)';
  });
  setTimeout(function () {
    el.style.opacity = '0';
    el.style.transform = 'translateY(-10px)';
    setTimeout(function () { el.remove(); }, 350);
  }, 2600);
}

/* Date du jour en français */
function dashToday() {
  return new Date().toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' });
}

/* ---------- Dates des formulaires (input type=date) ----------
   Stockage en ISO (yyyy-mm-dd) + conversion pour l'affichage. */

/* Date du jour au format des inputs date */
function dashTodayIso() {
  var d = new Date();
  return d.getFullYear() + '-' +
    String(d.getMonth() + 1).padStart(2, '0') + '-' +
    String(d.getDate()).padStart(2, '0');
}

/* ISO -> « 5 février 2026 ». Les anciennes valeurs déjà en
   français sont renvoyées telles quelles. */
function dashFormatDate(value) {
  var v = (value || '').trim();
  if (/^\d{4}-\d{2}-\d{2}$/.test(v)) {
    var p = v.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2])
      .toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' });
  }
  return v;
}

/* Valeur compatible input[type=date] : accepte l'ISO ou une
   ancienne date française (« 5 février 2026 ») ; sinon vide. */
var DASH_MONTHS = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin',
  'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
function dashToInputDate(value) {
  var v = (value || '').trim();
  if (/^\d{4}-\d{2}-\d{2}$/.test(v)) return v;
  var m = v.match(/^(\d{1,2})\s+(\S+)\s+(\d{4})$/);
  if (m) {
    var idx = DASH_MONTHS.indexOf(m[2].toLowerCase());
    if (idx > -1) {
      return m[3] + '-' + String(idx + 1).padStart(2, '0') + '-' + String(+m[1]).padStart(2, '0');
    }
  }
  return '';
}

/* Message pour liste vide */
function dashEmptyState(msg) {
  return '<div class="text-center py-14 text-slate-400">' +
    '<iconify-icon icon="lucide:inbox" class="text-5xl mb-3 inline-block"></iconify-icon>' +
    '<p class="font-medium">' + msg + '</p></div>';
}

/* ============================================================
   Semis automatique : les exemples statiques écrits en HTML
   (elements [data-demo] du conteneur) deviennent des donnees
   reelles au premier chargement, si la cle n'existe pas encore.
   Ensuite l'admin peut les modifier ou les supprimer librement.
   ============================================================ */
function dashSeedFromHtml(key, listEl, mapper) {
  try {
    if (localStorage.getItem(DASH_KEYS[key] || key) !== null) return;
  } catch (e) {
    return;
  }
  var items = [];
  if (listEl && listEl.querySelectorAll) {
    listEl.querySelectorAll('[data-demo]').forEach(function (el) {
      var item = mapper(el);
      if (item && typeof item === 'object') items.push(item);
    });
  }
  if (items.length) dashSet(key, items);
}

/* Afficher/masquer le bandeau actif dans les pages publiques */
function dashHeroActiveCount() {
  return dashGet('hero', []).filter(function (s) { return s.active !== false; }).length;
}

/* ============================================================
   Upload d'images : fichier local -> dataURL redimensionnée
   (stockable dans localStorage, sans serveur)
   ============================================================ */
function dashReadImage(file, callback) {
  var maxDim = 1280;
  var quality = 0.75;
  if (!file) {
    callback(null, 'Veuillez choisir un fichier image.');
    return;
  }
  if (file.type.indexOf('image/') !== 0) {
    callback(null, 'Veuillez choisir un fichier image (JPG, PNG, WebP).');
    return;
  }
  var reader = new FileReader();
  reader.onload = function (e) {
    var img = new Image();
    img.onload = function () {
      var ratio = Math.min(1, maxDim / Math.max(img.width, img.height));
      var canvas = document.createElement('canvas');
      canvas.width = Math.round(img.width * ratio);
      canvas.height = Math.round(img.height * ratio);
      canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
      callback(canvas.toDataURL('image/jpeg', quality));
    };
    img.onerror = function () { callback(null, 'Impossible de lire cette image.'); };
    img.src = e.target.result;
  };
  reader.onerror = function () { callback(null, 'Impossible de lire ce fichier.'); };
  reader.readAsDataURL(file);
}

/* ============================================================
   Modales generiques
   ============================================================ */
function dashOpenModal(id) {
  var m = document.getElementById(id);
  if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
}

function dashCloseModal(id) {
  var m = document.getElementById(id);
  if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}

/* ============================================================
   Notifications (flash) : disparition automatique apres 2 s
   ============================================================ */
function dashAutoDismissFlashes(delay) {
  document.querySelectorAll('.flash-msg').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .35s ease, transform .35s ease';
      el.style.opacity = '0';
      el.style.transform = 'translateY(-10px)';
      setTimeout(function () { el.remove(); }, 380);
    }, delay || 2000);
  });
}

document.addEventListener('DOMContentLoaded', function () {
  dashAutoDismissFlashes(2000);
});