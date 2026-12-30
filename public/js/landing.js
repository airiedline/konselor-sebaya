document.addEventListener('DOMContentLoaded', () => {
  const nav = document.querySelector('.lp-nav');
  const menu = document.getElementById('lp-menu');
  const burger = document.querySelector('[data-menu]');
  const links = [...document.querySelectorAll('.lp-links a[href^="#"]')];

  // Bayangan navbar saat digulir
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Menu mobile
  const setMenu = open => { menu.classList.toggle('open', open); burger?.setAttribute('aria-expanded', open); };
  burger?.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
  links.forEach(a => a.addEventListener('click', () => setMenu(false)));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

  // Tandai menu aktif sesuai bagian yang sedang dilihat
  const sections = links.map(a => document.querySelector(a.getAttribute('href'))).filter(Boolean);
  const spy = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id));
      }
    });
  }, { rootMargin: '-45% 0px -50% 0px' });
  sections.forEach(s => spy.observe(s));

  // Animasi muncul halus
  const reveal = new IntersectionObserver((entries, obs) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('[data-reveal]').forEach(el => { el.classList.add('rv'); reveal.observe(el); });
});