(() => {
  const root = document.getElementById('cb');
  if (!root) return;

  const KEY = 'sobat_chat_v1';
  const url = root.dataset.url;
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const panel = root.querySelector('.cb-panel');
  const bubble = root.querySelector('.cb-bubble');
  const log = root.querySelector('.cb-log');
  const chipsBox = root.querySelector('.cb-chips');
  const form = root.querySelector('.cb-form');
  const input = form.querySelector('textarea');
  const sendBtn = form.querySelector('button');

  const GREETING = 'Hai, aku Sobat, asisten AI di sini 💙 Kalau kamu lagi ragu apakah perlu cerita ke konselor, kita ngobrol dulu aja ya. Nggak ada jawaban yang salah.';
  const CHIPS = ['Aku ragu, perlu konsul nggak ya?', 'Konselor sebaya itu apa?', 'Gimana cara mulai bercerita?'];

  let history = [];
  try { history = JSON.parse(sessionStorage.getItem(KEY) || '[]'); } catch (e) {}
  let busy = false;

  const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(history.slice(-20))); } catch (e) {} };

  const add = (kind, text) => {
    const d = document.createElement('div');
    d.className = 'cb-msg ' + kind;
    d.textContent = text;          // textContent: aman dari XSS
    log.appendChild(d);
    log.scrollTop = log.scrollHeight;
    return d;
  };

  const render = () => {
    log.innerHTML = '';
    add('bot', GREETING);
    history.forEach(m => add(m.role === 'user' ? 'me' : 'bot', m.content));
    chipsBox.innerHTML = '';
    if (history.length === 0) {
      CHIPS.forEach(t => {
        const b = document.createElement('button');
        b.type = 'button'; b.textContent = t;
        b.addEventListener('click', () => send(t));
        chipsBox.appendChild(b);
      });
    }
  };

  const setOpen = (open) => {
    panel.hidden = !open;
    bubble.hidden = true;
    if (open) { render(); input.focus(); sessionStorage.setItem('sobat_bubble', '1'); }
  };

  root.querySelectorAll('[data-cb-toggle]').forEach(b => b.addEventListener('click', () => setOpen(panel.hidden)));
  root.querySelector('[data-cb-bubble-close]').addEventListener('click', () => { bubble.hidden = true; sessionStorage.setItem('sobat_bubble', '1'); });
  root.querySelector('[data-cb-clear]').addEventListener('click', () => {
    history = []; sessionStorage.removeItem(KEY); render();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && !panel.hidden) setOpen(false); });

  // Gelembung ajakan muncul sekali per sesi
  if (!sessionStorage.getItem('sobat_bubble')) setTimeout(() => { if (panel.hidden) bubble.hidden = false; }, 2500);

  async function send(text) {
    text = (text || '').trim();
    if (!text || busy) return;
    busy = true; sendBtn.disabled = true; input.value = ''; chipsBox.innerHTML = '';

    history.push({ role: 'user', content: text.slice(0, 1000) });
    add('me', text);
    save();

    const typing = document.createElement('div');
    typing.className = 'cb-msg bot cb-typing';
    typing.innerHTML = '<i></i><i></i><i></i>';
    log.appendChild(typing); log.scrollTop = log.scrollHeight;

    // Kirim maksimal 10 pesan terakhir, dimulai dari pesan pengguna
    let payload = history.slice(-10);
    while (payload.length && payload[0].role !== 'user') payload.shift();

    const ctl = new AbortController();
    const timer = setTimeout(() => ctl.abort(), 150000);

    try {
      const res = await fetch(url, {
        method: 'POST',
        signal: ctl.signal,
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ messages: payload })
      });
      typing.remove();

      if (res.status === 419) { add('bot', 'Halaman perlu dimuat ulang dulu ya. Coba segarkan halaman, lalu kirim lagi.'); }
      else if (res.status === 429) { add('bot', 'Pelan-pelan dulu ya, kamu mengirim terlalu cepat. Coba lagi sebentar lagi.'); }
      else if (!res.ok) { add('bot', 'Maaf, ada gangguan. Coba lagi sebentar lagi ya.'); }
        else {
        const data = await res.json();
        add('bot', data.reply);
        // Pesan cadangan sistem tidak dimasukkan ke riwayat, supaya AI tidak ikut "terbawa"
        if (!data.fallback) history.push({ role: 'assistant', content: data.reply });
        if (data.urgent && data.emergency) add('urgent', '💗 ' + data.emergency);
        save();
      }
    } catch (e) {
      typing.remove();
      add('bot', 'Maaf, balasanku terlalu lama atau ada gangguan koneksi. Coba lagi ya.');
    } finally {
      clearTimeout(timer);
      busy = false; sendBtn.disabled = false; input.focus();
    }
  }

  form.addEventListener('submit', e => { e.preventDefault(); send(input.value); });
  input.addEventListener('keydown', e => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); send(input.value); } });
})();