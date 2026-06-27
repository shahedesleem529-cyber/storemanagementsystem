@extends('layout')

@section('title', 'قائمة المواد')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">قائمة المواد</h2>
            
            @auth
                @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                    <a href="{{ route('items.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        + إضافة مادة جديدة
                    </a>
                @endif
            @endauth
        </div>

        <!-- شريط البحث والتصفية -->
        <div class="mb-6 bg-gray-50 p-4 rounded-lg">
            <form method="GET" action="{{ route('items.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <input type="text" name="search" placeholder="بحث باسم المادة..." 
                           value="{{ request('search') }}"
                           class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <select name="store_id" class="w-full border rounded-lg px-3 py-2">
                        <option value="">جميع المخازن</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->StoreID }}" {{ request('store_id') == $store->StoreID ? 'selected' : '' }}>
                                {{ $store->StoreName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <select name="supplier_id" class="w-full border rounded-lg px-3 py-2">
                        <option value="">جميع الموردين</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->SupplierID }}" {{ request('supplier_id') == $supplier->SupplierID ? 'selected' : '' }}>
                                {{ $supplier->SupplierName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}>
                        <span class="mr-2">عرض المواد المنخفضة فقط</span>
                    </label>
                </div>
                <div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded w-full">
                        بحث وتصفية
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-right">
                            <a href="{{ route('items.index', array_merge(request()->all(), ['sort' => 'ItemID', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}">
                                # @if(request('sort') == 'ItemID') {{ request('direction') == 'asc' ? '↑' : '↓' }} @endif
                            </a>
                        </th>
                        <th class="px-4 py-2 text-right">
                            <a href="{{ route('items.index', array_merge(request()->all(), ['sort' => 'ItemName', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}">
                                اسم المادة @if(request('sort') == 'ItemName') {{ request('direction') == 'asc' ? '↑' : '↓' }} @endif
                            </a>
                        </th>
                        <th class="px-4 py-2 text-right">
                            <a href="{{ route('items.index', array_merge(request()->all(), ['sort' => 'Quantity', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}">
                                الكمية @if(request('sort') == 'Quantity') {{ request('direction') == 'asc' ? '↑' : '↓' }} @endif
                            </a>
                        </th>
                        <th class="px-4 py-2 text-right">تاريخ الإضافة</th>
                        <th class="px-4 py-2 text-right">تاريخ الصلاحية</th>
                        <th class="px-4 py-2 text-right">المورد</th>
                        <th class="px-4 py-2 text-right">المخزن</th>
                        <th class="px-4 py-2 text-right">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $item->ItemID }}</td>
                        <td class="px-4 py-2">{{ $item->ItemName }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded text-white {{ $item->Quantity < 10 ? 'bg-red-500' : 'bg-green-500' }}">
                                {{ $item->Quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $item->EntryDate ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->ExpiryDate ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->supplier->SupplierName ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->store->StoreName ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @auth
                                @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                                    <a href="{{ route('items.edit', $item->ItemID) }}" 
                                       class="text-blue-600 hover:text-blue-800 mr-2">تعديل</a>
                                @endif

                                @if(Auth::user()->Role == 'Manager')
                                    <form action="{{ route('items.destroy', $item->ItemID) }}" 
                                          method="POST" 
                                          class="inline" 
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه المادة؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                                    </form>
                                @endif
                            @endauth

                            @guest
                                <span class="text-gray-400">غير مسموح</span>
                            @endguest
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">لا توجد مواد مسجلة</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- روابط التقسيم (Pagination) -->
        <div class="mt-4">
            {{ $items->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection