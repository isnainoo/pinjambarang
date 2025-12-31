@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <strong>Edit Barang</strong>
                </div>

                <div class="card-body">
                    <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Kode Barang --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" value="{{ $item->kode_barang }}" disabled>
                            <small class="text-muted">Kode barang tidak dapat diubah.</small>
                        </div>

                        {{-- Nama Barang --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input
                                type="text"
                                name="nama_barang"
                                class="form-control"
                                value="{{ old('nama_barang', $item->nama_barang) }}"
                                required
                            >
                        </div>

                        <div class="row">
                            {{-- Kategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Elektronik" {{ $item->kategori == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                                    <option value="Furniture" {{ $item->kategori == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                                    <option value="Alat Tulis" {{ $item->kategori == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                                    <option value="Lainnya" {{ $item->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                            {{-- Stok --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok</label>
                                <input
                                    type="number"
                                    name="stok"
                                    class="form-control"
                                    value="{{ old('stok', $item->stok) }}"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                        </div>

                        {{-- Gambar --}}
                        <div class="mb-3">
                            <label class="form-label">Ganti Gambar (Opsional)</label>
                            <input type="file" name="gambar" class="form-control">

                            @if($item->gambar)
                                <div class="mt-2">
                                    <small class="text-muted">Gambar Saat Ini:</small><br>
                                    <img
                                        src="data:image/jpeg;base64,{{ $item->gambar }}"
                                        width="120"
                                        class="img-thumbnail mt-1"
                                        alt="Gambar Barang"
                                    >
                                </div>
                            @endif
                        </div>

                        {{-- TOMBOL (UPDATED) --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                &larr; Kembali ke Daftar
                            </a>
                            
                            <button type="submit" class="btn btn-primary">
                                Simpan Barang
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
