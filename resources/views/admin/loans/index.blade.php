@extends('layouts.app')

@section('content')
<div class="container">

    {{-- HEADER + TOMBOL KEMBALI --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                &larr; Kembali
            </a>
            <h2 class="mb-0">Daftar Peminjaman</h2>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Peminjam</th>
                        <th>Barang</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                        <tr>
                            <td>{{ $loan->user->name }}</td>
                            <td>{{ $loan->item->nama_barang }}</td>
                            <td>{{ $loan->tanggal_pinjam }}</td>
                            <td>{{ $loan->tanggal_kembali ?? '-' }}</td>
                            <td>
                                @if($loan->status === 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($loan->status === 'dipinjam')
                                    <span class="badge bg-success">Sedang Dipinjam</span>
                                @elseif($loan->status === 'kembali')
                                    <span class="badge bg-primary">Sudah Kembali</span>
                                @elseif($loan->status === 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                {{-- TOMBOL CHAT --}}
                                <a href="{{ route('loan.chat', $loan->id) }}"
                                   class="btn btn-sm btn-info text-white me-1">
                                    💬 Chat
                                </a>

                                {{-- AKSI BERDASARKAN STATUS --}}
                                @if($loan->status === 'pending')
                                    <form action="{{ route('admin.loans.approve', $loan->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-success"
                                            onclick="return confirm('Setujui peminjaman ini?')">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.loans.reject', $loan->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Tolak peminjaman ini?')">
                                            Tolak
                                        </button>
                                    </form>

                                @elseif($loan->status === 'dipinjam')
                                    <form action="{{ route('admin.loans.return', $loan->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm btn-secondary"
                                            onclick="return confirm('Barang sudah dikembalikan?')">
                                            Selesai / Kembali
                                        </button>
                                    </form>

                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Data peminjaman belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
