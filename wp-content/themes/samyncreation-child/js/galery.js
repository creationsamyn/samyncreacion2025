document.addEventListener('DOMContentLoaded', () => {
  const lightbox = document.getElementById('lightbox');
  if (!lightbox) return; // evita errores si no existe

  const lightboxImg = lightbox.querySelector('.lightbox-img');
  const closeBtn   = lightbox.querySelector('.close');

  // abrir
  document.querySelectorAll('.portfolio .work img').forEach(img => {
    img.addEventListener('click', () => {
      lightbox.style.display = 'flex';
      lightbox.setAttribute('aria-hidden', 'false');
      lightboxImg.src = img.currentSrc || img.src;
      lightboxImg.alt = img.alt || '';
      document.body.style.overflow = 'hidden';
    });
  });

  // cerrar helpers
  function hideLB() {
    lightbox.style.display = 'none';
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  if (closeBtn) closeBtn.addEventListener('click', hideLB);

  // clic fuera de la imagen
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) hideLB();
  });

  // ESC para cerrar
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && lightbox.style.display === 'flex') hideLB();
  });
});
