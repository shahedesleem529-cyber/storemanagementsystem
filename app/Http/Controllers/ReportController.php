<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Store;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:Manager');
    }

    // صفحة التقارير الرئيسية
    public function index()
    {
        return view('reports.index');
    }

    // تقرير المخزون
    public function stock()
    {
        $items = Item::with('store')->get();
        $totalItems = Item::count();
        $totalQuantity = Item::sum('Quantity');
        $lowStock = Item::where('Quantity', '<', 10)->count();
        
        return view('reports.stock', compact('items', 'totalItems', 'totalQuantity', 'lowStock'));
    }

    // تقرير الحركات
    public function transactions()
    {
        $transactions = Transaction::with(['item', 'user'])->orderBy('TransactionDate', 'desc')->get();
        return view('reports.transactions', compact('transactions'));
    }
}