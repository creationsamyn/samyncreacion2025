/* =========================
   main.js — robusto
   - Smooth scroll con offset
   - Scrollspy (sección más visible)
   - Play/Pause de videos
   ========================= */

const HEADER_H = (() => {
  const v = getComputedStyle(document.documentElement).getPropertyValue('--header-h');
  return parseInt(v || '76', 10) || 76;
})();

/* ---------- Smooth scroll ---------- */
document.querySelectorAll('a[href^="#"]').forEach(link => {
  link.addEventListener('click', (e) => {
    const hash = link.getAttribute('href');
    if (!hash || hash === '#') return;

    const target = document.querySelector(hash);
    if (!target) return;

    e.preventDefault(); // importante: NO usar passive en este addEventListener
    const y = Math.max(
      0,
      target.getBoundingClientRect().top + window.scrollY - HEADER_H - 12
    );
    window.scrollTo({ top: y, behavior: 'smooth' });

    history.pushState(null, '', hash);

    // cerrar menú móvil si está abierto
    const header = document.querySelector('.site-header');
    const btn = header?.querySelector('.hamburger');
    if (header?.classList.contains('is-open')) {
      btn?.setAttribute('aria-expanded', 'false');
      header.classList.remove('is-open');
    }
  });
});

/* ---------- Scrollspy ---------- */
document.addEventListener('DOMContentLoaded', () => {
  const menuLinks = Array.from(document.querySelectorAll('#primary-menu a[href^="#"]'));
  if (!menuLinks.length) return;

  // mapa id -> link
  const linkById = new Map();
  menuLinks.forEach(a => {
    const id = a.getAttribute('href').replace('#','').trim();
    if (id) linkById.set(id, a);
  });

  // secciones a observar
  const sections = Array.from(document.querySelectorAll('section[id], main[id]'))
    .filter(sec => linkById.has(sec.id));
  if (!sections.length) return;

  // resetea estado
  const activate = (id) => {
    menuLinks.forEach(a => a.classList.remove('active'));
    const link = linkById.get(id);
    if (link) link.classList.add('active');
  };

  // Observa con margen para compensar el header
  // top negativo = desplaza el umbral hacia abajo (tal cual el header)
  const obs = new IntersectionObserver((entries) => {
    // elegimos la sección con mayor intersectionRatio
    let best = null;
    for (const e of entries) {
      if (!e.isIntersecting) continue;
      if (!best || e.intersectionRatio > best.intersectionRatio) {
        best = e;
      }
    }
    if (best?.target?.id) activate(best.target.id);
  }, {
    root: null,
    // header al tope, y dejamos un margen inferior para no activar la siguiente muy pronto
    rootMargin: `-${HEADER_H + 8}px 0px -55% 0px`,
    threshold: [0, 0.1, 0.25, 0.5, 0.75, 1]
  });

  sections.forEach(sec => obs.observe(sec));

  // Fallback por si hay saltos rápidos (opcional)
  let rafId = null;
  const onScroll = () => {
    if (rafId) return;
    rafId = requestAnimationFrame(() => {
      rafId = null;
      // sección cuyo top es más cercano (pero por debajo del header)
      let currentId = sections[0].id;
      let minDist = Infinity;
      sections.forEach(sec => {
        const dist = Math.abs(sec.getBoundingClientRect().top - HEADER_H);
        if (dist < minDist) { minDist = dist; currentId = sec.id; }
      });
      activate(currentId);
    });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
});

/* ---------- Videos play/pause según visibilidad ---------- */
(() => {
  const vids = document.querySelectorAll('.video-work');
  if (!vids.length) return;

  const vObs = new IntersectionObserver((ents) => {
    ents.forEach(ent => {
      const v = ent.target;
      if (ent.isIntersecting) v.play().catch(()=>{});
      else v.pause();
    });
  }, { threshold: 0.35, rootMargin: `-${HEADER_H}px 0px 0px 0px` });

  vids.forEach(v => vObs.observe(v));
})();
