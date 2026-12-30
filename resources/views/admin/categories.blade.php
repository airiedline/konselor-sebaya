@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="card">
    <h3>Tambah Kategori</h3>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="row" style="margin-top:0">
        @csrf
        <input name="name" placeholder="Nama kategori" required class="w-sm">
        <input name="description" placeholder="Deskripsi (opsional)" class="w-md">
        <button class="btn">Tambah</button>
    </form>
</div>

<div class="card tbl"><table class="rt">
    <thead><tr><th>Kategori</th><th>Deskripsi</th><th>Status</th><th style="width:60px">Edit</th></tr></thead><tbody>
    @foreach($categories as $c)
    <tr>
        <td data-label="Kategori"><b>{{ $c->name }}</b></td>
        <td data-label="Deskripsi">{{ $c->description ?: '-' }}</td>
        <td data-label="Status"><span class="badge {{ $c->is_active ? 'on' : 'off' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
        <td data-label=""><button type="button" class="icon-btn" data-open-modal="cat-{{ $c->id }}" title="Edit kategori" aria-label="Edit kategori">@include('partials.icon-pencil')</button></td>
    </tr>
    @endforeach
</tbody></table></div>

@foreach($categories as $c)
<dialog id="cat-{{ $c->id }}">
    <h3>Edit Kategori</h3>
    <form method="POST" action="{{ route('admin.categories.update', $c) }}">
        @csrf @method('PUT')
        <label>Nama kategori</label><input name="name" value="{{ $c->name }}" required maxlength="100">
        <label>Deskripsi</label><textarea name="description" rows="3" maxlength="255">{{ $c->description }}</textarea>
        <label>Status</label>
        <select name="is_active">
            <option value="1" @selected($c->is_active)>Aktif (tampil di form mahasiswa)</option>
            <option value="0" @selected(!$c->is_active)>Nonaktif (disembunyikan)</option>
        </select>
        <div class="row"><button class="btn">Simpan</button><button type="button" class="btn sec" data-close-modal>Batal</button></div>
    </form>
</dialog>
@endforeach
@endsection