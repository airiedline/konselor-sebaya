document.addEventListener('DOMContentLoaded', () => {
  // Tombol lihat/sembunyikan password
  document.querySelectorAll('[data-toggle-pw]').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = btn.parentElement.querySelector('input');
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.querySelector('.eye').hidden = show;
      btn.querySelector('.eye-off').hidden = !show;
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });
  });

  // Cerita panjang: tampil ringkas + tombol "Tampilkan semua cerita"
  document.querySelectorAll('[data-story]').forEach(box => {
    const text = box.querySelector('.clamp');
    const btn = box.querySelector('[data-toggle-story]');
    if (text.scrollHeight > text.clientHeight + 2) btn.hidden = false;
    btn.addEventListener('click', () => {
      const open = box.classList.toggle('open');
      btn.textContent = open ? 'Sembunyikan cerita' : 'Tampilkan semua cerita';
    });
  });

  // Modal edit (ikon pensil)
  document.querySelectorAll('[data-open-modal]').forEach(b =>
    b.addEventListener('click', () => document.getElementById(b.dataset.openModal).showModal()));
  document.querySelectorAll('[data-close-modal]').forEach(b =>
    b.addEventListener('click', () => b.closest('dialog').close()));
});
// Menu mobile (navbar dashboard)
document.addEventListener('DOMContentLoaded', () => {
  const burger = document.querySelector('.topbar [data-menu]');
  const menu = document.getElementById('appmenu');
  if (!burger || !menu) return;
  const set = open => { menu.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); };
  burger.addEventListener('click', () => set(!menu.classList.contains('open')));
  menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => set(false)));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') set(false); });
  window.matchMedia('(min-width: 901px)').addEventListener('change', () => set(false));
});