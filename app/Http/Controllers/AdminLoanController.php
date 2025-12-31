<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Item;

class AdminLoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'item'])->latest()->get();
        return view('admin.loans.index', compact('loans'));
    }

    public function approve($id)
    {
        $loan = Loan::findOrFail($id);
        $item = Item::findOrFail($loan->item_id);

        if ($item->stok < 1) {
            return back()->with('error', 'Stok barang habis, tidak bisa menyetujui!');
        }

        $item->decrement('stok');
        $loan->update(['status' => 'dipinjam']);

        return back()->with('success', 'Peminjaman disetujui. Stok berkurang.');
    }

    public function reject($id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function returnItem($id)
    {
        $loan = Loan::findOrFail($id);
        $item = Item::findOrFail($loan->item_id);

        $item->increment('stok');
        $loan->update([
            'status' => 'kembali',
            'tanggal_kembali' => now()
        ]);

        return back()->with('success', 'Barang telah dikembalikan. Stok bertambah.');
    }
}
