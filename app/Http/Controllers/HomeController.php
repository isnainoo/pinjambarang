<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $items = Item::where('stok', '>', 0)->get();

        $userLoans = Loan::with('item')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('home', compact('items', 'userLoans'));
    }
}
