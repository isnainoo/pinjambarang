@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ Auth::user()->role == 'admin' ? route('admin.loans.index') : route('dashboard') }}" class="btn btn-outline-secondary mb-3">&larr; Kembali</a>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">Detail Peminjaman</div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        @if($loan->item->gambar)
                            <img src="data:image/jpeg;base64,{{ $loan->item->gambar }}" class="img-fluid rounded" style="max-height: 150px;">
                        @endif
                    </div>
                    <h5>{{ $loan->item->nama_barang }}</h5>
                    <hr>
                    <p><strong>Peminjam:</strong> {{ $loan->user->name }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $loan->status == 'pending' ? 'warning' : ($loan->status == 'dipinjam' ? 'success' : 'danger') }}">
                            {{ strtoupper($loan->status) }}
                        </span>
                    </p>
                    <p><strong>Tgl Pinjam:</strong> {{ $loan->tanggal_pinjam }}</p>
                    <p><strong>Tgl Kembali:</strong> {{ $loan->tanggal_kembali }}</p>
                    <p><strong>Ket:</strong> {{ $loan->keterangan }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">💬 Diskusi / Chat</h5>
                </div>
                
                <div class="card-body bg-light" style="height: 400px; overflow-y: auto;">
                    @forelse($loan->messages as $msg)
                        <div class="d-flex {{ $msg->user_id == Auth::id() ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                            <div class="card {{ $msg->user_id == Auth::id() ? 'bg-primary text-white' : 'bg-white' }}" style="max-width: 75%;">
                                <div class="card-body p-2">
                                    <small class="fw-bold d-block {{ $msg->user_id == Auth::id() ? 'text-white-50' : 'text-muted' }}">
                                        {{ $msg->user->name }} • {{ $msg->created_at->format('H:i') }}
                                    </small>
                                    {{ $msg->message }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-muted mt-5">Belum ada percakapan. Mulai diskusi sekarang.</p>
                    @endforelse
                </div>

                <div class="card-footer bg-white">
                    <form action="{{ route('loan.chat.store', $loan->id) }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="message" class="form-control" placeholder="Tulis pesan..." required autocomplete="off">
                            <button class="btn btn-primary" type="submit">Kirim ✈️</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection