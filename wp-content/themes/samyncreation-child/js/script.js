// ============================
// Año dinámico en el footer
// ============================
(function(){
  const yearEl = document.getElementById('year');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }
})();

// ============================
// Menú móvil accesible
// ============================
document.addEventListener('DOMContentLoaded', () => {
  const header = document.querySelector('.site-header');
  const btn = document.querySelector('.hamburger') || document.querySelector('.menu-toggle');
  const menu = document.querySelector('.menu');

  if (!header || !btn || !menu) return;

  const closeMenu = () => {
    header.classList.remove('is-open');
    btn.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('nav-open');
  };

  const openMenu = () => {
    header.classList.add('is-open');
    btn.setAttribute('aria-expanded', 'true');
    document.body.classList.add('nav-open');
  };

  btn.addEventListener('click', () => {
    const open = header.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('nav-open', open);
  });

  // Cerrar al hacer clic en un enlace del menú
  menu.addEventListener('click', (e) => {
    if (e.target.closest('a')) closeMenu();
  });

  // Cerrar con ESC
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
  });

  // Cerrar si pasamos a escritorio
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 769) closeMenu();
  });
});

// ============================
// Estado del header en scroll
// ============================
(function(){
  const siteHeader = document.querySelector('.site-header');
  if (!siteHeader) return;

  const setState = () => {
    const atTop = window.scrollY < 24;
    siteHeader.classList.toggle('at-top', atTop);
    siteHeader.classList.toggle('scrolled', !atTop);
  };

  setState();
  window.addEventListener('scroll', setState, { passive: true });
})();

// ======================================
// Animaciones con IntersectionObserver
// ======================================
(function(){
  const items = document.querySelectorAll('[data-anim]');
  if (!items.length || !('IntersectionObserver' in window)) return;

  const itemsArr = Array.from(items);
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;

      const el = entry.target;
      const idx = itemsArr.indexOf(el);
      const delay = Math.max(0, idx) * 40; // 40ms por elemento
      el.style.transitionDelay = delay + 'ms';
      el.classList.add('show');
      io.unobserve(el);
    });
  }, { threshold: 0.12 });

  items.forEach(el => io.observe(el));
})();
