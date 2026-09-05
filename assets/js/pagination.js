/* ============================================================
   StarTech Academy - Pagination generique
   Les donnees restent generees nativement dans le HTML,
   le JavaScript ne fait que la pagination (afficher/masquer)
   ============================================================ */

function initPagination(opts) {
  var container = opts.container;
  var pagination = opts.pagination;
  var perPage = opts.perPage || 6;
  var visible = opts.visible || function () { return true; };

  var items = Array.prototype.slice.call(container.children);
  var page = 1;

  function totalPages() {
    return Math.max(1, Math.ceil(items.filter(visible).length / perPage));
  }

  function render() {
    var visibleItems = items.filter(visible);
    var pages = totalPages();
    if (page > pages) page = pages;

    items.forEach(function (item) {
      var idx = visibleItems.indexOf(item);
      var inPage = idx >= (page - 1) * perPage && idx < page * perPage;
      item.classList.toggle('hidden', idx === -1 || !inPage);
    });

    pagination.innerHTML = '';

    var prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'neu-button px-5 py-3 text-sm font-bold ' +
      (page === 1 ? 'text-slate-400 pointer-events-none' : 'text-indigo-600');
    prev.textContent = 'Précédent';
    prev.addEventListener('click', function () {
      if (page > 1) { page--; render(); }
    });
    pagination.appendChild(prev);

    for (var p = 1; p <= pages; p++) {
      (function (pNum) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'neu-button px-5 py-3 text-sm font-bold ' +
          (pNum === page ? 'bg-indigo-600 text-white' : 'text-slate-600');
        btn.textContent = pNum;
        btn.addEventListener('click', function () {
          page = pNum;
          render();
        });
        pagination.appendChild(btn);
      })(p);
    }

    var next = document.createElement('button');
    next.type = 'button';
    next.className = 'neu-button px-5 py-3 text-sm font-bold ' +
      (page === pages ? 'text-slate-400 pointer-events-none' : 'text-indigo-600');
    next.textContent = 'Suivant';
    next.addEventListener('click', function () {
      if (page < pages) { page++; render(); }
    });
    pagination.appendChild(next);
  }

  render();

  return {
    refresh: render,
    getPage: function () { return page; }
  };
}