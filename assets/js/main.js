(() => {
  const preloader = document.querySelector('.preloader');
  document.body.classList.add('loading');
  const dismiss = () => { if (!preloader) return; preloader.classList.add('done'); document.body.classList.remove('loading'); };
  window.addEventListener('load', () => setTimeout(dismiss, 550));
  setTimeout(dismiss, 2600);

  const menuButton = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.main-nav');
  if (menuButton && nav) {
    menuButton.addEventListener('click', () => {
      const open = menuButton.getAttribute('aria-expanded') === 'true';
      menuButton.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('open', !open);
    });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
      nav.classList.remove('open'); menuButton.setAttribute('aria-expanded', 'false');
    }));
  }

  const revealObserver = new IntersectionObserver(entries => entries.forEach(entry => {
    if (entry.isIntersecting) { entry.target.classList.add('visible'); revealObserver.unobserve(entry.target); }
  }), { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  // Cinematic hero image carousel: cross-fade + slow zoom, with manual controls.
  const hero = document.querySelector('.hero-cinematic');
  if (hero) {
    const slides = [...hero.querySelectorAll('.hero-slide')];
    const dots = [...hero.querySelectorAll('.hero-dot')];
    const count = hero.querySelector('.hero-count strong');
    const prev = hero.querySelector('.hero-prev');
    const next = hero.querySelector('.hero-next');
    let current = 0;
    let timer;
    let touchStart = 0;
    const showSlide = index => {
      current = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
      dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === current);
        dot.setAttribute('aria-pressed', String(i === current));
      });
      if (count) count.textContent = String(current + 1).padStart(2, '0');
    };
    const stop = () => window.clearInterval(timer);
    const start = () => {
      stop();
      if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        timer = window.setInterval(() => showSlide(current + 1), 5800);
      }
    };
    dots.forEach((dot, i) => dot.addEventListener('click', () => { showSlide(i); start(); }));
    if (prev) prev.addEventListener('click', () => { showSlide(current - 1); start(); });
    if (next) next.addEventListener('click', () => { showSlide(current + 1); start(); });
    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    hero.addEventListener('focusout', start);
    hero.addEventListener('touchstart', e => { touchStart = e.changedTouches[0].clientX; }, {passive:true});
    hero.addEventListener('touchend', e => {
      const delta = e.changedTouches[0].clientX - touchStart;
      if (Math.abs(delta) > 55) { showSlide(current + (delta < 0 ? 1 : -1)); start(); }
    }, {passive:true});
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    showSlide(0); start();
  }

  const glow = document.querySelector('.cursor-glow');
  if (glow && matchMedia('(pointer:fine)').matches) {
    window.addEventListener('mousemove', e => { glow.style.left = e.clientX + 'px'; glow.style.top = e.clientY + 'px'; glow.style.opacity = '.8'; }, {passive:true});
    document.addEventListener('mouseleave', () => glow.style.opacity = '0');
  }

})();
