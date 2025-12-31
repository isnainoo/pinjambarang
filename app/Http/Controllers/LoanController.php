<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            return back()->with('error', 'Admin tidak diperbolehkan meminjam barang. Gunakan akun User.');
        }

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'required|string|max:255',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($item->stok < 1) {
            return back()->with('error', 'Stok barang habis!');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'item_id' => $request->item_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending',
            'keterangan' => $request->keterangan,
        ]);

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil dikirim! Menunggu konfirmasi Admin.'
        );
    }
}
