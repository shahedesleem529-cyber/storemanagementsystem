<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Store;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // عرض جميع المواد مع البحث والتصفية
    public function index(Request $request)
    {
        $query = Item::with(['supplier', 'store']);
        
        // بحث بالاسم
        if ($request->has('search') && $request->search) {
            $query->where('ItemName', 'like', '%' . $request->search . '%');
        }
        
        // تصفية حسب المخزن
        if ($request->has('store_id') && $request->store_id) {
            $query->where('StoreID', $request->store_id);
        }
        
        // تصفية حسب المورد
        if ($request->has('supplier_id') && $request->supplier_id) {
            $query->where('SupplierID', $request->supplier_id);
        }
        
        // تصفية حسب الكمية المنخفضة
        if ($request->has('low_stock') && $request->low_stock) {
            $query->where('Quantity', '<', 10);
        }
        
        // ترتيب
        $sort = $request->get('sort', 'ItemID');
        $direction = $request->get('direction', 'asc');
        $query->orderBy($sort, $direction);
        
        $items = $query->paginate(15);
        $stores = Store::all();
        $suppliers = Supplier::all();
        
        return view('items.index', compact('items', 'stores', 'suppliers'));
    }

    // عرض صفحة إضافة مادة جديدة
    public function create()
    {
        $suppliers = Supplier::all();
        $stores = Store::all();
        return view('items.create', compact('suppliers', 'stores'));
    }

    // حفظ مادة جديدة في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'ItemName' => 'required|string|max:100',
            'Quantity' => 'required|integer|min:0',
            'EntryDate' => 'nullable|date',
            'ExpiryDate' => 'nullable|date|after:EntryDate',
            'SupplierID' => 'nullable|exists:suppliers,SupplierID',
            'StoreID' => 'nullable|exists:stores,StoreID',
        ]);

        Item::create($request->all());

        return redirect()->route('items.index')
            ->with('success', 'تم إضافة المادة بنجاح');
    }

    // عرض صفحة تعديل مادة
    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $suppliers = Supplier::all();
        $stores = Store::all();
        return view('items.edit', compact('item', 'suppliers', 'stores'));
    }

    // تحديث بيانات مادة
    public function update(Request $request, $id)
    {
        $request->validate([
            'ItemName' => 'required|string|max:100',
            'Quantity' => 'required|integer|min:0',
            'EntryDate' => 'nullable|date',
            'ExpiryDate' => 'nullable|date|after:EntryDate',
            'SupplierID' => 'nullable|exists:suppliers,SupplierID',
            'StoreID' => 'nullable|exists:stores,StoreID',
        ]);

        $item = Item::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('items.index')
            ->with('success', 'تم تحديث المادة بنجاح');
    }

    // حذف مادة
    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'تم حذف المادة بنجاح');
    }

    // عرض تفاصيل مادة
    public function show($id)
    {
        $item = Item::with(['supplier', 'store'])->findOrFail($id);
        return view('items.show', compact('item'));
    }

    // البحث المتقدم (إضافة جديدة)
    public function search(Request $request)
    {
        $query = Item::with(['supplier', 'store']);
        
        if ($request->has('q') && $request->q) {
            $query->where('ItemName', 'like', '%' . $request->q . '%');
        }
        
        $items = $query->paginate(15);
        $stores = Store::all();
        $suppliers = Supplier::all();
        
        return view('items.index', compact('items', 'stores', 'suppliers'));
    }
}