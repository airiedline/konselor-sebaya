@php($wa = $s->counselor->whatsappUrl())
<div class="sched">
    <div>
        <b>{{ $s->start_time->translatedFormat('l, d M Y · H:i') }}</b>
        <span class="badge {{ $s->status === 'confirmed' ? 'on' : '' }}">{{ $s->status === 'confirmed' ? 'Dikonfirmasi' : 'Menunggu konfirmasi' }}</span>
        <div class="muted">Konselor: {{ $s->counselor->name }}@if($s->report) · Laporan: {{ $s->report->title }}@endif</div>
        @if($s->student_note)<div class="muted">Catatanmu: {{ $s->student_note }}</div>@endif
        @if($s->status === 'requested')<div class="muted">Konselor akan mengonfirmasi atau menyesuaikan waktunya.</div>@endif
    </div>
    <div class="row" style="margin:0">
        @if($s->status === 'confirmed')
            @if($wa)
                <a class="btn wa sm" target="_blank" rel="noopener"
                   href="{{ $wa }}?text={{ rawurlencode('Halo Kak '.$s->counselor->name.', saya '.auth()->user()->name.'. Saya ingin berkomunikasi terkait jadwal konsultasi pada '.$s->start_time->translatedFormat('d M Y H:i').'.') }}">Hubungi via WhatsApp</a>
            @else
                <span class="muted">Konselor belum mencantumkan nomor WhatsApp.</span>
            @endif
        @endif
        <form method="POST" action="{{ route('student.schedules.cancel', $s) }}" onsubmit="return confirm('Batalkan jadwal ini?')">
            @csrf <button class="btn ghost-red sm">Batalkan</button>
        </form>
    </div>
</div>