<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Transaction::with(['item', 'user'])->orderBy('TransactionDate', 'desc');
        
        $perPage = $request->get('per_page', 15);
        $transactions = $query->paginate($perPage);
        
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::all();
        $users = User::all();
        return view('transactions.create', compact('items', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ItemID' => 'required|exists:items,ItemID',
            'TransactionType' => 'required|in:IN,OUT',
            'Quantity' => 'required|integer|min:1',
            'UserID' => 'required|exists:users,UserID',
        ]);

        $item = Item::findOrFail($request->ItemID);

        if ($request->TransactionType == 'OUT' && $item->Quantity < $request->Quantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة (المتوفرة: ' . $item->Quantity . ')');
        }

        Transaction::create([
            'ItemID' => $request->ItemID,
            'TransactionType' => $request->TransactionType,
            'Quantity' => $request->Quantity,
            'TransactionDate' => now(),
            'UserID' => $request->UserID,
        ]);

        if ($request->TransactionType == 'IN') {
            $item->Quantity += $request->Quantity;
        } else {
            $item->Quantity -= $request->Quantity;
        }
        $item->save();

        return redirect()->route('transactions.index')
            ->with('success', 'تم تسجيل الحركة بنجاح');
    }
}