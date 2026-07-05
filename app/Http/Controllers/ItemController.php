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

    public function index(Request $request)
    {
        $query = Item::with(['supplier', 'store']);
        
        if ($request->has('search') && $request->search) {
            $query->where('ItemName', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('store_id') && $request->store_id) {
            $query->where('StoreID', $request->store_id);
        }
        
        if ($request->has('supplier_id') && $request->supplier_id) {
            $query->where('SupplierID', $request->supplier_id);
        }
        
        if ($request->has('low_stock') && $request->low_stock) {
            $query->where('Quantity', '<', 10);
        }
        
        $sort = $request->get('sort', 'ItemID');
        $direction = $request->get('direction', 'asc');
        $query->orderBy($sort, $direction);
        
        $perPage = $request->get('per_page', 15);
        $items = $query->paginate($perPage);
        
        $stores = Store::all();
        $suppliers = Supplier::all();
        
        return view('items.index', compact('items', 'stores', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $stores = Store::all();
        return view('items.create', compact('suppliers', 'stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ItemName' => 'required|string|max:100',
            'Quantity' => 'required|integer|min:0',
            'EntryDate' => 'nullable|date',
            'ExpiryDate' => 'nullable|date|after:EntryDate',
            'SupplierID' => 'nullable|exists:suppliers,SupplierID',
            'StoreID' => 'nullable|exists:stores,StoreID',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/items'), $imageName);
            $data['image'] = 'images/items/' . $imageName;
        }

        Item::create($data);

        return redirect()->route('items.index')
            ->with('success', 'تم إضافة المادة بنجاح');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $suppliers = Supplier::all();
        $stores = Store::all();
        return view('items.edit', compact('item', 'suppliers', 'stores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ItemName' => 'required|string|max:100',
            'Quantity' => 'required|integer|min:0',
            'EntryDate' => 'nullable|date',
            'ExpiryDate' => 'nullable|date|after:EntryDate',
            'SupplierID' => 'nullable|exists:suppliers,SupplierID',
            'StoreID' => 'nullable|exists:stores,StoreID',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $item = Item::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/items'), $imageName);
            $data['image'] = 'images/items/' . $imageName;
        }

        $item->update($data);

        return redirect()->route('items.index')
            ->with('success', 'تم تحديث المادة بنجاح');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }
        
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'تم حذف المادة بنجاح');
    }

    public function show($id)
    {
        $item = Item::with(['supplier', 'store'])->findOrFail($id);
        return view('items.show', compact('item'));
    }

    public function search(Request $request)
    {
        $query = Item::with(['supplier', 'store']);
        
        if ($request->has('q') && $request->q) {
            $query->where('ItemName', 'like', '%' . $request->q . '%');
        }
        
        $perPage = $request->get('per_page', 15);
        $items = $query->paginate($perPage);
        $stores = Store::all();
        $suppliers = Supplier::all();
        
        return view('items.index', compact('items', 'stores', 'suppliers'));
    }
}