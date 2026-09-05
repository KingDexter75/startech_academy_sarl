/* ============================================================
   StarTech Academy - Script commun
   Navigation mobile, sidebar dashboard, theme clair/sombre,
   animations au scroll
   ============================================================ */

/* ---- Theme clair / sombre ---- */
function applyTheme(theme) {
  var root = document.documentElement;
  if (theme === 'dark') {
    root.classList.add('dark');
  } else {
    root.classList.remove('dark');
  }
  /* Synchronise daisyUI (checkbox, select, etc.) avec le thème courant */
  root.setAttribute('data-theme', theme);
  /* Icônes : lune visible en clair (bascule vers sombre), soleil visible en sombre */
  document.querySelectorAll('.theme-icon-sun').forEach(function (el) {
    el.classList.toggle('hidden', theme !== 'dark');
  });
  document.querySelectorAll('.theme-icon-moon').forEach(function (el) {
    el.classList.toggle('hidden', theme === 'dark');
  });
}

/* Application immédiate du thème sauvegardé (évite le flash au chargement)
   Le thème CLAIR est le thème par défaut du site. Seule une préférence
   explicitement enregistrée en "sombre" active le mode sombre. */
(function initTheme() {
  var saved = null;
  try { saved = localStorage.getItem('startech-theme'); } catch (e) {}
  applyTheme(saved === 'dark' ? 'dark' : 'light');
})();

/* ---- Menu mobile (site vitrine) ---- */
function toggleMobileMenu() {
  var menu = document.getElementById('mobile-menu');
  if (menu) menu.classList.toggle('hidden');
}

/* ---- Sidebar tableau de bord ---- */
function toggleSidebar() {
  var sidebar = document.getElementById('sidebar');
  if (sidebar) sidebar.classList.toggle('-translate-x-full');
  var overlay = document.getElementById('sidebar-overlay');
  if (overlay) overlay.classList.toggle('hidden');
}

/* ---- Liaison des boutons après chargement du DOM ---- */
/* Le guard empêche les doubles écouteurs si le script est chargé deux fois */
function initSiteScripts() {
  if (window.__startechMainLoaded) return;
  window.__startechMainLoaded = true;

  document.querySelectorAll('.mobile-menu-toggle').forEach(function (btn) {
    btn.addEventListener('click', toggleMobileMenu);
  });

  document.querySelectorAll('.sidebar-toggle').forEach(function (btn) {
    btn.addEventListener('click', toggleSidebar);
  });

  var sidebarOverlay = document.getElementById('sidebar-overlay');
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', toggleSidebar);

  document.querySelectorAll('.theme-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var isDark = document.documentElement.classList.contains('dark');
      var theme = isDark ? 'light' : 'dark';
      applyTheme(theme);
      try { localStorage.setItem('startech-theme', theme); } catch (e) {}
    });
  });

  /* ---- Disparition automatique des messages flash après 2 secondes ---- */
  document.querySelectorAll('.flash-msg').forEach(function (msg) {
    setTimeout(function () {
      msg.style.transition = 'opacity .4s ease, transform .4s ease';
      msg.style.opacity = '0';
      msg.style.transform = 'translateY(-8px)';
      setTimeout(function () {
        if (msg.parentNode) msg.parentNode.removeChild(msg);
      }, 400);
    }, 2000);
  });

  /* ---- Animations d'apparition au scroll ---- */
  var observerOptions = { threshold: 0.1 };
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-fade-up');
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);
  document.querySelectorAll('.animate-fade-up').forEach(function (el) {
    observer.observe(el);
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initSiteScripts);
} else {
  initSiteScripts();
}
