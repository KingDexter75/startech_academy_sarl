<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StarTech Academy</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { darkMode: 'class' };</script>
<link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.css" rel="stylesheet" type="text/css">
<script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
<link rel="stylesheet" href="<?= PATH ?>assets/css/style.css?v=3">
<script src="<?= PATH ?>assets/js/main.js?v=4" defer></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>

<style>
  @media (max-width: 890px) {
    .sidebar-toggle {
      display: block !important;
    }
  }

  /* ----- Swiper : hero (remplit la hauteur) ----- */
  .hero-swiper,
  .hero-swiper .swiper-wrapper,
  .hero-swiper .swiper-slide {
    height: 100%;
  }

  /* ----- Swiper : témoignages (hauteurs égales) ----- */
  .testimonials-swiper .swiper-wrapper {
    align-items: stretch;
  }

  /* Boutons de navigation du hero */
  .hero-swiper-nav.swiper-button-prev,
  .hero-swiper-nav.swiper-button-next {
    width: 44px;
    height: 44px;
    background: rgba(79, 70, 229, 0.85);
    color: #fff;
    border-radius: 50%;
  }
  .hero-swiper-nav.swiper-button-prev,
  .hero-swiper-nav.swiper-button-next {
    top: 50%;
    transform: translateY(-50%);
  }
  .hero-swiper-nav.swiper-button-prev { left: 8px; }
  .hero-swiper-nav.swiper-button-next { right: 8px; }
  .hero-swiper-nav::after {
    font-size: 18px;
  }

  /* Pagination du hero */
  .hero-swiper-pagination.swiper-pagination-bullets {
    bottom: 10px;
  }
  .hero-swiper-pagination .swiper-pagination-bullet {
    background: #fff;
    opacity: 0.5;
  }
  .hero-swiper-pagination .swiper-pagination-bullet-active {
    opacity: 1;
  }

  /* Boutons de navigation des témoignages */
  .testimonials-swiper-nav.swiper-button-prev,
  .testimonials-swiper-nav.swiper-button-next {
    width: 44px;
    height: 44px;
    background: rgba(79, 70, 229, 0.85);
    color: #fff;
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
  }
  .testimonials-swiper-nav.swiper-button-prev { left: -8px; }
  .testimonials-swiper-nav.swiper-button-next { right: -8px; }
  .testimonials-swiper-nav::after {
    font-size: 18px;
  }
</style>
