<div id="cb" data-url="{{ route('chatbot') }}">
    <div class="cb-bubble" hidden>
        Ragu mau cerita?<br>Ngobrol dulu yuk 💬
        <button type="button" aria-label="Tutup" data-cb-bubble-close>×</button>
    </div>

    <section class="cb-panel" hidden role="dialog" aria-label="Ngobrol dengan Sobat">
        <header class="cb-head">
            <div class="cb-avatar">@include('partials.mascot', ['size' => 38])</div>
            <div class="cb-title"><b>Sobat</b><small>Asisten AI Konselor Sebaya</small></div>
            <button type="button" class="cb-x" data-cb-clear title="Hapus percakapan" aria-label="Hapus percakapan">⟲</button>
            <button type="button" class="cb-x" data-cb-toggle aria-label="Tutup obrolan">×</button>
        </header>
        <div class="cb-log" aria-live="polite"></div>
        <div class="cb-chips"></div>
        <form class="cb-form">
            <textarea rows="1" maxlength="1000" placeholder="Tulis pesanmu…" aria-label="Pesan"></textarea>
            <button type="submit">Kirim</button>
        </form>
        <p class="cb-foot">Sobat adalah AI, bukan manusia atau konselor. Percakapan ini tidak disimpan di website dan tidak bisa dilihat konselor.</p>
    </section>

    <button type="button" class="cb-fab" data-cb-toggle aria-label="Buka obrolan dengan Sobat">@include('partials.mascot', ['size' => 62])</button>
</div>