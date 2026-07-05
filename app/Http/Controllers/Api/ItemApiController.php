<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Http\Resources\ItemResource;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    public function index()
    {
        $items = Item::with(['supplier', 'store'])->paginate(15);
        return ItemResource::collection($items);
    }

    public function show($id)
    {
        $item = Item::with(['supplier', 'store'])->findOrFail($id);
        return new ItemResource($item);
    }

    public function store(Request $request)
    {
        $request->validate([
            'ItemName' => 'required|string|max:100',
            'Quantity' => 'required|integer|min:0',
        ]);

        $item = Item::create($request->all());
        return new ItemResource($item);
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);
        $item->update($request->all());
        return new ItemResource($item);
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'تم حذف المادة بنجاح']);
    }
}