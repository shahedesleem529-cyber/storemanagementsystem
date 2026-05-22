<?php

namespace app\Http\Controllers;

use App\Models\Supplier;
use Collator;
use Illuminate\Routing\Controller;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }
}
