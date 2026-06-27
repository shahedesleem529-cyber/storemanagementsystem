<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Item;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stores = Store::withCount('items')->get();
        return view('stores.index', compact('stores'));
    }

    public function create()
    {
        return view('stores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'StoreName' => 'required|string|max:100',
            'Location' => 'nullable|string|max:150',
            'ManagerName' => 'nullable|string|max:100',
            'ContactInfo' => 'nullable|string|max:100',
        ]);

        Store::create($request->all());
        return redirect()->route('stores.index')->with('success', 'تم إضافة المخزن بنجاح');
    }

 public function show($id)
{
    $store = Store::findOrFail($id);
    
    // جلب المواد المرتبطة بالمخزن
    $items = Item::where('StoreID', $id)->get();
    $itemsCount = $items->count();
    $totalQuantity = $items->sum('Quantity');
    
    return view('stores.show', compact('store', 'items', 'itemsCount', 'totalQuantity'));
}
    public function edit($id)
    {
        $store = Store::findOrFail($id);
        return view('stores.edit', compact('store'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'StoreName' => 'required|string|max:100',
            'Location' => 'nullable|string|max:150',
            'ManagerName' => 'nullable|string|max:100',
            'ContactInfo' => 'nullable|string|max:100',
        ]);

        $store = Store::findOrFail($id);
        $store->update($request->all());
        return redirect()->route('stores.index')->with('success', 'تم تحديث المخزن بنجاح');
    }

    public function destroy($id)
    {
        $store = Store::findOrFail($id);
        
        if ($store->items()->count() > 0) {
            return redirect()->route('stores.index')
                ->with('error', 'لا يمكن حذف المخزن لأنه يحتوي على مواد');
        }
        
        $store->delete();
        return redirect()->route('stores.index')->with('success', 'تم حذف المخزن بنجاح');
    }
}