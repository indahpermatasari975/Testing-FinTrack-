@extends('layouts.app')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('body-class', 'crud-layout')
@section('content')
<div class="page-head crud-head"><div><h1>{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1><p>Isi nama dan pilih jenis kategori.</p></div><a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">← Kembali</a></div>
<div class="card-soft form-card crud-form-card"><form class="row g-3" method="POST" action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}">@csrf @if($category->exists) @method('PUT') @endif
<div class="mb-3 col-md-6"><label class="form-label" for="name">Nama kategori</label><input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="Contoh: Gaji" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3 col-md-6"><label class="form-label" for="type">Jenis uang</label><select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required><option value="">Pilih jenis</option>@foreach(['income' => 'Pemasukan', 'expense' => 'Pengeluaran'] as $value => $label)<option value="{{ $value }}" @selected(old('type', $category->type) === $value)>{{ $label }}</option>@endforeach</select>@error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="col-12"><button class="btn btn-primary px-4">Simpan kategori</button> <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a></div></form></div>
@endsection
