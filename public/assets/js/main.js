(() => {
  const $ = (s) => document.querySelector(s);
  const countdown = $('#countdown');
  if (countdown) {
    const target = new Date(countdown.dataset.date).getTime();
    const update = () => {
      let diff = Math.max(0, target - Date.now());
      const values = {
        days: Math.floor(diff / 86400000),
        hours: Math.floor(diff / 3600000) % 24,
        minutes: Math.floor(diff / 60000) % 60,
        seconds: Math.floor(diff / 1000) % 60
      };
      Object.entries(values).forEach(([id, value]) => { const el = document.getElementById(id); if (el) el.textContent = String(value).padStart(2, '0'); });
    };
    update(); setInterval(update, 1000);
  }

  const reveal = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('is-visible'); observer.unobserve(entry.target); }
    }), { threshold: .12 });
    reveal.forEach(el => observer.observe(el));
  } else reveal.forEach(el => el.classList.add('is-visible'));

  const audio = $('#weddingMusic'), musicBtn = $('#musicToggle');
  if (audio && musicBtn) {
    const setMusicState = (playing) => {
      musicBtn.classList.toggle('playing', playing);
      musicBtn.querySelector('span').textContent = playing ? 'Tắt nhạc' : 'Nhạc';
      musicBtn.setAttribute('aria-label', playing ? 'Tắt nhạc' : 'Bật nhạc');
    };
    const playMusic = async () => {
      try { await audio.play(); setMusicState(true); return true; }
      catch (_) { setMusicState(false); return false; }
    };
    playMusic();
    const firstInteraction = () => {
      if (audio.paused) playMusic();
      document.removeEventListener('pointerdown', firstInteraction);
      document.removeEventListener('keydown', firstInteraction);
    };
    document.addEventListener('pointerdown', firstInteraction, { once: true });
    document.addEventListener('keydown', firstInteraction, { once: true });
    musicBtn.addEventListener('click', async () => {
      if (audio.paused) await playMusic();
      else { audio.pause(); setMusicState(false); }
    });
  }

  const photos = window.WEDDING_PHOTOS || [], box = $('#lightbox'), image = $('#lightboxImage'), count = $('#lightboxCount');
  let current = 0, touchX = 0;
  const show = (index) => {
    if (!photos.length) return;
    current = (index + photos.length) % photos.length;
    image.src = photos[current]; count.textContent = `${current + 1} / ${photos.length}`;
  };
  document.querySelectorAll('.gallery-item').forEach(btn => btn.addEventListener('click', () => {
    show(Number(btn.dataset.index)); box.classList.add('open'); box.setAttribute('aria-hidden', 'false'); document.body.classList.add('no-scroll');
  }));
  const close = () => { box.classList.remove('open'); box.setAttribute('aria-hidden', 'true'); document.body.classList.remove('no-scroll'); };
  $('.lightbox-close')?.addEventListener('click', close);
  $('.lightbox-prev')?.addEventListener('click', () => show(current - 1));
  $('.lightbox-next')?.addEventListener('click', () => show(current + 1));
  box?.addEventListener('click', e => { if (e.target === box) close(); });
  document.addEventListener('keydown', e => {
    if (!box.classList.contains('open')) return;
    if (e.key === 'Escape') close(); if (e.key === 'ArrowLeft') show(current - 1); if (e.key === 'ArrowRight') show(current + 1);
  });
  image?.addEventListener('touchstart', e => { touchX = e.changedTouches[0].screenX; }, {passive:true});
  image?.addEventListener('touchend', e => { const delta = e.changedTouches[0].screenX - touchX; if (Math.abs(delta) > 45) show(current + (delta < 0 ? 1 : -1)); }, {passive:true});
})();
