// js/lazy-videos.js
(function(){
  const vids = document.querySelectorAll('video.video-work[data-src]');
  if (!vids.length) return;
  if (!('IntersectionObserver' in window)) {
    // Fallback: carga inmediata si no hay IO
    vids.forEach(v => {
      if (!v.querySelector('source')) {
        const s = document.createElement('source');
        s.src = v.dataset.src;
        s.type = 'video/mp4';
        v.appendChild(s);
        v.load();
      }
    });
    return;
  }

  const io = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const v = entry.target;
      if (v.dataset.loaded) { obs.unobserve(v); return; }

      // Añadir <source> real
      if (!v.querySelector('source') && v.dataset.src) {
        const s = document.createElement('source');
        s.src = v.dataset.src;
        s.type = 'video/mp4';
        v.appendChild(s);
      }

      // Config común
      v.muted = true;
      v.playsInline = true;
      v.setAttribute('disablepictureinpicture','');
      v.setAttribute('controlsList','nofullscreen nodownload noplaybackrate noremoteplayback');

      v.load();            // muestra primer frame/poster
      // v.play().catch(()=>{}); // descomenta si quieres autoplay

      v.dataset.loaded = '1';
      obs.unobserve(v);
    });
  }, { rootMargin: '200px 0px', threshold: 0.1 });

  vids.forEach(v => io.observe(v));
})();
