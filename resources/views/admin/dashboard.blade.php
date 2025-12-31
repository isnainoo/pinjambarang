@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    {{ __('Dashboard Admin') }}
                </div>

                <div class="card-body">
                    <h3>Selamat Datang, Admin!</h3>
                    <p>Anda bisa mengelola data barang dan peminjaman di sini.</p>
                    
                    {{-- Kelola Barang --}}
                    <a href="{{ route('items.index') }}" class="btn btn-success">
                        Kelola Barang
                    </a>

                    {{-- Data Peminjaman --}}
                    <a href="{{ route('admin.loans.index') }}" class="btn btn-warning">
                        Data Peminjaman
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
