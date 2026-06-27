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
    // عرض جميع الحركات
    public function index()
    {
        $transactions = Transaction::with(['item', 'user'])->orderBy('TransactionDate', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    }

    // عرض صفحة إضافة حركة جديدة
    public function create()
    {
        $items = Item::all();
        $users = User::all();
        return view('transactions.create', compact('items', 'users'));
    }

    // حفظ حركة جديدة وتحديث الكمية
    public function store(Request $request)
    {
        $request->validate([
            'ItemID' => 'required|exists:items,ItemID',
            'TransactionType' => 'required|in:IN,OUT',
            'Quantity' => 'required|integer|min:1',
            'UserID' => 'required|exists:users,UserID',
        ]);

        // إضافة الحركة
        $transaction = Transaction::create([
            'ItemID' => $request->ItemID,
            'TransactionType' => $request->TransactionType,
            'Quantity' => $request->Quantity,
            'TransactionDate' => now(),
            'UserID' => $request->UserID,
        ]);

        // تحديث كمية المادة
        $item = Item::find($request->ItemID);
        if ($request->TransactionType == 'IN') {
            $item->Quantity += $request->Quantity;
        } else {
            if ($item->Quantity < $request->Quantity) {
                return back()->with('error', 'الكمية المطلوبة غير متوفرة');
            }
            $item->Quantity -= $request->Quantity;
        }
        $item->save();

        return redirect()->route('transactions.index')
            ->with('success', 'تم تسجيل الحركة بنجاح');
    }
}