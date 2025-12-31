@extends('layouts.app')

@section('content')
<div class="container">
    
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">📦 Peminjaman Saya</h5>
        </div>
        <div class="card-body">
            @if($userLoans->isEmpty())
                <p class="text-muted text-center mb-0">Anda belum pernah meminjam barang.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($userLoans as $loan)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($loan->item->gambar)
                                            <img src="data:image/jpeg;base64,{{ $loan->item->gambar }}"
                                                 width="40" height="40"
                                                 class="rounded me-2"
                                                 style="object-fit: cover;">
                                        @endif
                                        <strong>{{ $loan->item->nama_barang }}</strong>
                                    </div>
                                </td>
                                <td>{{ date('d M Y', strtotime($loan->tanggal_pinjam)) }}</td>
                                <td>{{ date('d M Y', strtotime($loan->tanggal_kembali)) }}</td>
                                <td>
                                    @if($loan->status == 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @elseif($loan->status == 'dipinjam')
                                        <span class="badge bg-success">Sedang Dipinjam</span>
                                        <small class="d-block text-muted mt-1" style="font-size: 0.7rem;">
                                            Harap kembalikan tepat waktu
                                        </small>
                                    @elseif($loan->status == 'kembali')
                                        <span class="badge bg-secondary">Sudah Dikembalikan</span>
                                    @elseif($loan->status == 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $loan->keterangan }}</td>
                                <td class="text-center">
                                    <a href="{{ route('loan.chat', $loan->id) }}"
                                       class="btn btn-sm btn-info text-white">
                                        💬 Detail / Chat
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <hr class="my-5">

    <h2 class="mb-4">Daftar Barang Tersedia</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row">
        @forelse($items as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div style="height: 200px; overflow: hidden;"
                     class="bg-light d-flex align-items-center justify-content-center">
                    @if($item->gambar)
                        <img src="data:image/jpeg;base64,{{ $item->gambar }}"
                             class="card-img-top"
                             style="object-fit: cover; height: 100%; width: 100%;">
                    @else
                        <span class="text-muted">No Image</span>
                    @endif
                </div>

                <div class="card-body">
                    <h5 class="card-title">{{ $item->nama_barang }}</h5>
                    <span class="badge bg-secondary mb-2">{{ $item->kategori }}</span>
                    <p class="card-text text-muted small">
                        {{ Str::limit($item->deskripsi, 80) }}
                    </p>
                    <p class="fw-bold text-primary">Stok: {{ $item->stok }}</p>
                </div>

                <div class="card-footer bg-white border-0">
                    <button type="button"
                            class="btn btn-primary w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPinjam{{ $item->id }}">
                        Ajukan Peminjaman
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL PINJAM -->
        <div class="modal fade" id="modalPinjam{{ $item->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Pinjam: {{ $item->nama_barang }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('loans.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="item_id" value="{{ $item->id }}">

                            <div class="mb-3">
                                <label class="form-label">Tanggal Pinjam</label>
                                <input type="date"
                                       name="tanggal_pinjam"
                                       class="form-control"
                                       required
                                       min="{{ date('Y-m-d') }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Kembali</label>
                                <input type="date"
                                       name="tanggal_kembali"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Keperluan</label>
                                <textarea name="keterangan"
                                          class="form-control"
                                          rows="2"
                                          required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary">
                                Konfirmasi Pinjam
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada barang tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
