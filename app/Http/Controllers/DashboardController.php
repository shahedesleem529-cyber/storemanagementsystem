<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\Request;
use App\Models\Supplier;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth; // 👈 أضف هذا السطر

class DashboardController extends Controller
{
    // 👇 أضف هذه الدالة (__construct) لحماية الـ Dashboard
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // إحصائيات المواد
        $totalItems = Item::count();
        $totalQuantity = Item::sum('Quantity');
        $lowStockItems = Item::where('Quantity', '<', 10)->count();
        $expiredItems = Item::where('ExpiryDate', '<', now())->count();
        
        // إحصائيات المواد حسب المخازن
        $itemsByStore = Store::withCount('items')->get();
        
        // إحصائيات الحركات
        $totalTransactions = Transaction::count();
        $totalIn = Transaction::where('TransactionType', 'IN')->sum('Quantity');
        $totalOut = Transaction::where('TransactionType', 'OUT')->sum('Quantity');
        
        // الحركات اليومية (آخر 7 أيام)
        $dailyTransactions = Transaction::selectRaw('DATE(TransactionDate) as date, 
            SUM(CASE WHEN TransactionType = "IN" THEN Quantity ELSE 0 END) as total_in,
            SUM(CASE WHEN TransactionType = "OUT" THEN Quantity ELSE 0 END) as total_out')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(7)
            ->get();
        
        // إحصائيات الطلبات
        $pendingRequests = Request::where('Status', 'Pending')->count();
        $approvedRequests = Request::where('Status', 'Approved')->count();
        $rejectedRequests = Request::where('Status', 'Rejected')->count();
        $totalRequests = Request::count();
        
        // أحدث المواد
        $recentItems = Item::with(['supplier', 'store'])
            ->orderBy('EntryDate', 'desc')
            ->limit(5)
            ->get();
        
        // أحدث الحركات
        $recentTransactions = Transaction::with(['item', 'user'])
            ->orderBy('TransactionDate', 'desc')
            ->limit(5)
            ->get();
        
        // أحدث الطلبات
        $recentRequests = Request::with(['item', 'user'])
            ->orderBy('RequestDate', 'desc')
            ->limit(5)
            ->get();
        
        // إحصائيات الموردين والمخازن
        $totalSuppliers = Supplier::count();
        $totalStores = Store::count();
        $totalUsers = User::count();
        
        // أكثر المواد طلباً
        $mostRequestedItems = Request::selectRaw('ItemID, SUM(RequestedQuantity) as total_requested')
            ->with('item')
            ->groupBy('ItemID')
            ->orderBy('total_requested', 'desc')
            ->limit(5)
            ->get();
        
        return view('dashboard', compact(
            'totalItems', 'totalQuantity', 'lowStockItems', 'expiredItems',
            'itemsByStore', 'totalTransactions', 'totalIn', 'totalOut',
            'dailyTransactions', 'pendingRequests', 'approvedRequests', 
            'rejectedRequests', 'totalRequests', 'recentItems', 
            'recentTransactions', 'recentRequests', 'totalSuppliers', 
            'totalStores', 'totalUsers', 'mostRequestedItems'
        ));
    }
}