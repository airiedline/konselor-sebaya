@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
@php($roles = ['student' => 'Mahasiswa', 'counselor' => 'Konselor', 'admin' => 'Admin'])

@if(session('temp_password'))
    @php($tp = session('temp_password'))
    <div class="alert note">
        <b>Password sementara untuk {{ $tp['name'] }} ({{ $tp['email'] }})</b>
        <div class="temp-pw" style="margin-top:.5rem">
            <code id="tpw">{{ $tp['password'] }}</code>
            <button type="button" class="btn sm" onclick="navigator.clipboard.writeText(document.getElementById('tpw').textContent);this.textContent='Tersalin ✓'">Salin</button>
        </div>
        <div class="muted" style="margin-top:.4rem">Password ini hanya tampil sekali. Berikan ke pengguna dan sarankan menggantinya setelah masuk.</div>
    </div>
@endif

<div class="card">
    <h3>Tambah Akun</h3>
    <form method="POST" action="{{ route('admin.users.store') }}" class="grid g3">
        @csrf
        <div><label>Nama</label><input name="name" required></div>
        <div><label>Email</label><input type="email" name="email" required></div>
        <div><label>NIM (mahasiswa)</label><input name="student_id"></div>
        <div><label>No. WhatsApp (untuk konselor)</label><input name="phone" placeholder="08xxxxxxxxxx"></div>
        <div><label>Role</label>
            <select name="role">@foreach($roles as $k => $v)<option value="{{ $k }}" @selected($k === 'counselor')>{{ $v }}</option>@endforeach</select>
        </div>
        <div><label>Password</label>@include('partials.password', ['name' => 'password', 'required' => true, 'minlength' => 8, 'autocomplete' => 'new-password'])</div>
        <div style="align-self:end"><button class="btn">Simpan</button></div>
    </form>
</div>

<div class="card tbl"><table>
    <tr><th>Nama</th><th>Email</th><th>Role</th><th>WhatsApp</th><th>Status</th><th style="width:60px">Edit</th></tr>
    @foreach($users as $u)
    <tr>
        <td>{{ $u->name }}</td>
        <td>{{ $u->email }}</td>
        <td>{{ $roles[$u->role] ?? $u->role }}</td>
        <td>{{ $u->phone ?: '-' }}</td>
        <td><span class="badge {{ $u->is_active ? 'on' : 'off' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td><button type="button" class="icon-btn" data-open-modal="user-{{ $u->id }}" title="Edit pengguna" aria-label="Edit pengguna">@include('partials.icon-pencil')</button></td>
    </tr>
    @endforeach
</table>{{ $users->links() }}</div>

@foreach($users as $u)
<dialog id="user-{{ $u->id }}">
    <h3>Edit Pengguna</h3>
    <p class="muted">{{ $u->email }}</p>

    <form method="POST" action="{{ route('admin.users.update', $u) }}">
        @csrf @method('PUT')
        <label>Nama</label><input name="name" value="{{ $u->name }}" required maxlength="100">
        <label>No. WhatsApp</label><input name="phone" value="{{ $u->phone }}" placeholder="08xxxxxxxxxx">

        @if($u->id !== auth()->id())
            <label>Role</label>
            <select name="role">@foreach($roles as $k => $v)<option value="{{ $k }}" @selected($u->role === $k)>{{ $v }}</option>@endforeach</select>
            <label>Status akun</label>
            <select name="is_active">
                <option value="1" @selected($u->is_active)>Aktif</option>
                <option value="0" @selected(!$u->is_active)>Nonaktif (tidak bisa login)</option>
            </select>
        @else
            <p class="muted">Role dan status akun sendiri tidak dapat diubah.</p>
        @endif

        <label>Ganti password (ketik password baru)</label>
        @include('partials.password', ['name' => 'password', 'minlength' => 8, 'autocomplete' => 'new-password', 'placeholder' => 'Kosongkan jika tidak diganti'])

        <div class="row"><button class="btn">Simpan</button><button type="button" class="btn sec" data-close-modal>Batal</button></div>
    </form>

    <div class="danger-zone">
        <div class="muted" style="margin-bottom:.5rem">Lupa password? Buat password sementara, lalu berikan ke pengguna.</div>
        <form method="POST" action="{{ route('admin.users.reset', $u) }}" onsubmit="return confirm('Buat password sementara? Password lama tidak berlaku lagi.')">
            @csrf <button class="btn sec sm">Buat password sementara</button>
        </form>

        @if($u->id !== auth()->id())
        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="margin-top:.8rem" onsubmit="return confirm('Hapus akun ini secara permanen?')">
            @csrf @method('DELETE') <button class="btn ghost-red sm">Hapus akun</button>
        </form>
        @endif
    </div>
</dialog>
@endforeach
@endsection