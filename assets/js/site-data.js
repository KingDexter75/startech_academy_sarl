/* ============================================================
   StarTech Academy - Donnees du dashboard
   Rendu des images hero sur la page d'accueil depuis localStorage
   ============================================================ */

(function () {
  function get(key, fallback) {
    try {
      var raw = localStorage.getItem(key);
      if (!raw) return fallback || [];
      var data = JSON.parse(raw);
      return Array.isArray(data) ? data : (fallback || []);
    } catch (e) {
      return fallback || [];
    }
  }

/* ---------- Images Hero (page d'accueil) ----------
   Priorité aux images du dashboard ; sinon on garde les
   images statiques écrites dans le HTML. Dans les deux cas,
   le diaporama fait defiler toutes les images .hero-slide. */
var slides = get('startech-hero-images', []).filter(function (s) {
  return s.active !== false && (s.url || s.image);
});
var heroBox = document.getElementById('hero-slides');
if (heroBox) {
  if (slides.length) {
    heroBox.querySelectorAll('img.hero-slide').forEach(function (el) { el.remove(); });
    slides.forEach(function (s, i) {
      var img = document.createElement('img');
      img.src = s.url || s.image;
      img.alt = s.alt || s.title || 'StarTech Academy';
      img.className = 'hero-slide absolute inset-0 w-full h-full object-contain transition-opacity duration-1000';
      img.style.opacity = i === 0 ? '1' : '0';
      img.style.zIndex = i === 0 ? '2' : '1';
      heroBox.appendChild(img);
    });
  }
  var slideImgs = heroBox.querySelectorAll('img.hero-slide');
  if (slideImgs.length > 1) {
    var heroIdx = 0;
    setInterval(function () {
      if (slideImgs[heroIdx].isConnected === false) return;
      slideImgs[heroIdx].style.opacity = '0';
      slideImgs[heroIdx].style.zIndex = '1';
      heroIdx = (heroIdx + 1) % slideImgs.length;
      slideImgs[heroIdx].style.opacity = '1';
      slideImgs[heroIdx].style.zIndex = '2';
    }, 5000);
  }
}
})();