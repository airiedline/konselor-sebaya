@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')

<div class="card">
    <div class="row" style="margin-top:0;justify-content:space-between">
        <div class="row" style="margin:0">
            <a class="btn sec sm" href="{{ route('counselor.dashboard') }}">← Kembali</a>
            @if(!$report->assigned_counselor_id)
                <form method="POST" action="{{ route('counselor.reports.claim', $report) }}">@csrf<button class="btn sm">Ambil laporan ini</button></form>
            @endif
        </div>
        <span class="muted">Status saat ini: <span class="badge">{{ $report->statusLabel() }}</span></span>
    </div>
    <hr>
    <div class="muted" style="margin-bottom:.5rem">Ubah status penanganan</div>
    <form method="POST" action="{{ route('counselor.reports.status', $report) }}" class="status-group">
        @csrf
        @foreach(['in_review', 'in_progress', 'completed', 'closed'] as $s)
            <button name="status" value="{{ $s }}" class="pill s-{{ $s }} {{ $report->status === $s ? 'on' : '' }}">{{ \App\Models\Report::STATUS_LABELS[$s] }}</button>
        @endforeach
    </form>
</div>

<div class="card" id="jadwal">
    <h3>Jadwal Konsultasi</h3>
    @if(!auth()->user()->phone)
        <div class="alert err">Nomor WhatsApp-mu belum diisi, jadi mahasiswa belum bisa menghubungimu setelah jadwal dikonfirmasi. Minta admin mengisinya di menu Pengguna.</div>
    @endif

    @forelse($schedules as $s)
    <div class="sched">
        <div>
            <b>{{ $s->start_time->translatedFormat('l, d M Y · H:i') }}</b>
            <span class="badge {{ $s->status === 'confirmed' ? 'on' : ($s->status === 'cancelled' ? 'off' : '') }}">{{ ['requested' => 'Menunggu konfirmasi', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan', 'available' => 'Tersedia'][$s->status] ?? $s->status }}</span>
            <div class="muted">Diajukan {{ $s->student->name }}@if($s->student_note) · “{{ $s->student_note }}”@endif</div>
        </div>
        @if($s->status === 'requested')
        <form method="POST" class="row" style="margin:0">
            @csrf
            <input type="datetime-local" name="start_time" value="{{ $s->start_time->format('Y-m-d\TH:i') }}" class="w-auto" required>
            <button class="btn green sm" formaction="{{ route('counselor.schedules.confirm', $s) }}">Konfirmasi</button>
            <button class="btn ghost-red sm" formaction="{{ route('counselor.schedules.decline', $s) }}" onclick="return confirm('Tolak pengajuan jadwal ini?')">Tolak</button>
        </form>
        @endif
    </div>
    @empty
        <p class="muted">
            @if($report->status === 'in_progress')
                Mahasiswa sudah diajak mengajukan jadwal. Menunggu pengajuan.
            @else
                Setelah status menjadi “Sedang ditangani”, mahasiswa akan diajak mengajukan jadwal.
            @endif
        </p>
    @endforelse
</div>

<div class="grid g2">
    {{-- KIRI: LAPORAN ASLI --}}
    <div class="card">
        <h3>Laporan Asli Mahasiswa</h3>
        @if($report->is_urgent)<div class="alert err">Ditandai mendesak. Segera tindak lanjuti sesuai prosedur darurat kampus.</div>@endif
        <p class="muted">{{ $report->student->name }} ({{ $report->student->student_id }}) · {{ $report->category->name }} · {{ $report->created_at->format('d M Y H:i') }}</p>
        <h4>{{ $report->title }}</h4>
        @include('partials.story', ['text' => $report->story])
        <hr>
        <p><b>Sejak kapan:</b> {{ $report->started_when ?: '-' }}</p>
        <p><b>Dampak:</b> <span class="pre">{{ $report->impact ?: '-' }}</span></p>
        <p><b>Bantuan dibutuhkan:</b> {{ $report->help_needed ?: '-' }}</p>
    </div>

    {{-- KANAN: RINGKASAN AI BERKELOMPOK --}}
    <div class="card">
        <h3>Ringkasan Otomatis (AI)</h3>

        @if(!$ai)
            <p class="muted">Belum ada ringkasan AI.</p>

        @elseif($ai->status === 'pending')
            <p class="muted">AI sedang menyusun ringkasan… muat ulang halaman beberapa saat lagi.</p>

        @elseif($ai->status === 'failed')
            <div class="alert err">Pemrosesan AI gagal: {{ $ai->error_message }}</div>

        @elseif($ai->status === 'draft')
            <div class="alert note">Ini draft dari AI. AI hanya merangkum isi cerita tanpa diagnosis. Periksa dan sesuaikan dulu sebelum disetujui.</div>
            <form method="POST">
                @csrf
                <label>Ringkasan</label>
                <textarea name="summary" rows="3" maxlength="1500">{{ old('summary', $ai->summary) }}</textarea>
                <label>Poin penting (satu per baris)</label>
                <textarea name="key_points" rows="4">{{ old('key_points', implode("\n", $ai->key_points ?? [])) }}</textarea>
                <label>Upaya yang sudah dilakukan mahasiswa (satu per baris)</label>
                <textarea name="student_efforts" rows="3">{{ old('student_efforts', implode("\n", $ai->student_efforts ?? [])) }}</textarea>
                <label>Perlu dikonfirmasi ke mahasiswa (satu per baris)</label>
                <textarea name="unconfirmed_info" rows="3">{{ old('unconfirmed_info', implode("\n", $ai->unconfirmed_info ?? [])) }}</textarea>
                <div class="row">
                    <button class="btn green" formaction="{{ route('counselor.ai.approve', $ai) }}">Setujui</button>
                    <button class="btn sec" formaction="{{ route('counselor.ai.save', $ai) }}">Simpan perubahan</button>
                    <button class="btn ghost-red" formaction="{{ route('counselor.ai.reject', $ai) }}" onclick="return confirm('Tolak ringkasan ini?')">Tolak</button>
                </div>
            </form>

        @elseif($ai->status === 'approved')
            <span class="badge on">Disetujui</span>
            <span class="muted">{{ $ai->reviewed_at?->format('d M Y H:i') }}</span>
            <div class="sum">
                <h4>Ringkasan</h4><p>{{ $ai->summary }}</p>
                @foreach([['Poin penting', $ai->key_points], ['Upaya yang sudah dilakukan mahasiswa', $ai->student_efforts], ['Perlu dikonfirmasi', $ai->unconfirmed_info]] as [$label, $items])
                    <h4>{{ $label }}</h4>
                    @if($items)<ul>@foreach($items as $i)<li>{{ $i }}</li>@endforeach</ul>
                    @else<p class="muted">Belum disebutkan</p>@endif
                @endforeach
            </div>

        @else
            <p class="muted">Ringkasan ditolak (versi {{ $ai->version }}).</p>
        @endif

        @if(!$ai || in_array($ai->status, ['failed', 'rejected']) || ($ai->status === 'pending' && $ai->created_at->lt(now()->subMinutes(3))))
            <form method="POST" action="{{ route('counselor.ai.retry', $report) }}" class="row">
                @csrf<button class="btn sec">{{ $ai ? 'Minta AI memproses ulang' : 'Buat ringkasan AI' }}</button>
            </form>
        @endif
    </div>
</div>

{{-- PENANGANAN YANG DILAKUKAN --}}
<div class="card">
    <h3>Penanganan yang Dilakukan</h3>
    <form method="POST" action="{{ route('counselor.notes.store', $report) }}">
        @csrf
        <label>Tambah catatan penanganan</label>
        <textarea name="content" rows="3" maxlength="5000" placeholder="mis. Sesi pertama dilakukan. Mahasiswa menceritakan... Disepakati langkah berikutnya...">{{ old('content') }}</textarea>
        <label class="check"><input type="checkbox" name="visible_to_student" value="1"> Tampilkan catatan ini ke mahasiswa</label>
        <button class="btn sm" style="margin-top:.8rem">Simpan catatan</button>
    </form>
    <hr>
    @forelse($report->notes->sortByDesc('created_at') as $n)
        <div class="muted">
            {{ $n->created_at->format('d M Y H:i') }} · {{ $n->counselor->name }}
            <span class="badge">{{ $n->ai_record_id ? 'Dari ringkasan AI' : 'Penanganan' }}</span>
            @if($n->visible_to_student)<span class="badge on">Terlihat mahasiswa</span>@endif
        </div>
        <div class="pre" style="margin-top:.3rem">{{ $n->content }}</div><hr>
    @empty
        <p class="muted">Belum ada catatan.</p>
    @endforelse
</div>
@endsection