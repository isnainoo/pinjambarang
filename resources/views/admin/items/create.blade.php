@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Tambah Barang Baru
                </div>

                <div class="card-body">
                    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Kode Barang --}}
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input 
                                type="text" 
                                name="kode_barang" 
                                class="form-control @error('kode_barang') is-invalid @enderror"
                                placeholder="Contoh: LPT-001"
                                value="{{ old('kode_barang') }}"
                            >
                            @error('kode_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nama Barang --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input 
                                type="text" 
                                name="nama_barang" 
                                class="form-control"
                                value="{{ old('nama_barang') }}"
                                required
                            >
                        </div>

                        <div class="row">
                            {{-- Kategori --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Furniture">Furniture</option>
                                    <option value="Alat Tulis">Alat Tulis</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>

                            {{-- Stok --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stok Awal</label>
                                <input 
                                    type="number" 
                                    name="stok" 
                                    class="form-control"
                                    min="1"
                                    value="{{ old('stok', 1) }}"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea 
                                name="deskripsi" 
                                class="form-control" 
                                rows="3"
                            >{{ old('deskripsi') }}</textarea>
                        </div>

                        {{-- Gambar --}}
                        <div class="mb-3">
                            <label class="form-label">Upload Gambar</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>

                        {{-- Tombol Aksi --}}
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
