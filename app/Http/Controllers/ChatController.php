<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanMessage;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function show($loan_id)
    {
        $loan = Loan::with(['messages.user', 'item', 'user'])->findOrFail($loan_id);

        if (Auth::user()->role !== 'admin' && Auth::id() !== $loan->user_id) {
            abort(403, 'Anda tidak punya akses ke percakapan ini.');
        }

        return view('chat_detail', compact('loan'));
    }

    public function store(Request $request, $loan_id)
    {
        $request->validate(['message' => 'required']);

        LoanMessage::create([
            'loan_id' => $loan_id,
            'user_id' => Auth::id(),
            'message' => $request->message
        ]);

        return back()->with('success', 'Pesan terkirim');
    }
}
