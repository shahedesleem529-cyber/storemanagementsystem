<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;

class RequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // عرض جميع الطلبات مع Pagination
    public function index(HttpRequest $request)
    {
        $query = Request::with(['item', 'user'])->orderBy('RequestDate', 'desc');
        
        $perPage = $request->get('per_page', 15);
        $requests = $query->paginate($perPage);
        
        return view('requests.index', compact('requests'));
    }

    // عرض صفحة إضافة طلب جديد
    public function create()
    {
        $items = Item::all();
        $users = User::all();
        return view('requests.create', compact('items', 'users'));
    }

    // حفظ طلب جديد
    public function store(HttpRequest $httpRequest)
    {
        $httpRequest->validate([
            'DepartmentName' => 'required|string|max:100',
            'ItemID' => 'required|exists:items,ItemID',
            'RequestedQuantity' => 'required|integer|min:1',
            'UserID' => 'required|exists:users,UserID',
        ]);

        Request::create([
            'DepartmentName' => $httpRequest->DepartmentName,
            'ItemID' => $httpRequest->ItemID,
            'RequestedQuantity' => $httpRequest->RequestedQuantity,
            'Status' => 'Pending',
            'RequestDate' => now(),
            'UserID' => $httpRequest->UserID,
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'تم إرسال الطلب بنجاح');
    }

    // عرض تفاصيل طلب
    public function show($id)
    {
        $request = Request::with(['item', 'user'])->findOrFail($id);
        return view('requests.show', compact('request'));
    }

    // الموافقة على طلب
    public function approve($id)
    {
        $request = Request::findOrFail($id);
        $item = Item::find($request->ItemID);
        
        if ($item->Quantity < $request->RequestedQuantity) {
            return back()->with('error', 'الكمية المطلوبة غير متوفرة في المخزن');
        }
        
        $request->update(['Status' => 'Approved']);
        $item->Quantity -= $request->RequestedQuantity;
        $item->save();
        
        return redirect()->route('requests.index')
            ->with('success', 'تم الموافقة على الطلب وخصم الكمية من المخزن');
    }

    // رفض طلب
    public function reject($id)
    {
        $request = Request::findOrFail($id);
        $request->update(['Status' => 'Rejected']);
        
        return redirect()->route('requests.index')
            ->with('success', 'تم رفض الطلب');
    }
}