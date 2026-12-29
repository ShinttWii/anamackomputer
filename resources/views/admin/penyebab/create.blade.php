@extends('layouts.admin')
@section('title', 'Tambah Penyebab')
@section('content')
<div class="page-header">
  <h1><i class="bi bi-plus-circle text-orange me-2"></i>Tambah Penyebab</h1>
  <a href="{{ route('admin.penyebab.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="admin-card"><div class="admin-card-body">
  <form method="POST" action="{{ route('admin.penyebab.store') }}" novalidate>
    @csrf
    <div class="mb-3">
      <label class="form-label">Kode Penyebab <span class="text-danger">*</span></label>
      <input type="text" name="kode" value="{{ old('kode', $nextKode) }}" class="form-control @error('kode') is-invalid @enderror" style="text-transform:uppercase;">
      @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Kerusakan <span class="text-danger">*</span></label>
      <select name="kerusakan_id" class="form-select @error('kerusakan_id') is-invalid @enderror">
        <option value="">-- Pilih Kerusakan --</option>
        @foreach($kerusakans as $k)<option value="{{ $k->id }}" {{ old('kerusakan_id') == $k->id ? 'selected' : '' }}>{{ $k->kode }} — {{ $k->nama }}</option>@endforeach
      </select>
      @error('kerusakan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
      <label class="form-label">Deskripsi Penyebab <span class="text-danger">*</span></label>
      <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Tulis tiap penyebab di baris baru (Enter), contoh:&#10;Debu menumpuk pada kipas pendingin&#10;Bearing atau bantalan kipas mengalami keausan&#10;Kipas mengalami kerusakan fisik">{{ old('deskripsi') }}</textarea>
      @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-text"><i class="bi bi-info-circle me-1"></i>Tekan <kbd>Enter</kbd> untuk memisahkan tiap poin — setiap baris akan tampil sebagai poin terpisah di hasil diagnosis.</div>
    </div>
    <div class="d-flex gap-2">
      <button type="submit" class="btn-amk"><i class="bi bi-check-lg"></i>Simpan</button>
      <a href="{{ route('admin.penyebab.index') }}" class="btn btn-outline-secondary" style="border-radius:8px;">Batal</a>
    </div>
  </form>
</div></div>
</div></div>
@endsection
