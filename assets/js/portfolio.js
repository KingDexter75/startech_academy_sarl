/* ============================================================
   StarTech Academy - Portfolio
   Filtrage + pagination des projets (donnees statiques en HTML)
   ============================================================ */

var activeFilter = 'all';
var projectPager = null;

document.querySelectorAll('.filter-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    activeFilter = btn.dataset.filter;
    document.querySelectorAll('.filter-btn').forEach(function (b) {
      b.classList.toggle('active', b === btn);
    });
    projectPager.refresh();
  });
});

projectPager = initPagination({
  container: document.getElementById('project-grid'),
  pagination: document.getElementById('pagination'),
  perPage: 6,
  visible: function (item) {
    return activeFilter === 'all' || item.dataset.category === activeFilter;
  }
});