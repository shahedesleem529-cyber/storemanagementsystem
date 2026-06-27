@extends('layout')

@section('title', 'تفاصيل المخزن')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">🏪 {{ $store->StoreName }}</h2>
            <div class="space-x-2 space-x-reverse">
                <a href="{{ route('stores.edit', $store->StoreID) }}" 
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    تعديل
                </a>
                <a href="{{ route('stores.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    رجوع
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">الموقع</p>
                <p class="font-bold">{{ $store->Location ?? 'غير محدد' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">المدير</p>
                <p class="font-bold">{{ $store->ManagerName ?? 'غير محدد' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">معلومات الاتصال</p>
                <p class="font-bold">{{ $store->ContactInfo ?? 'لا يوجد' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">إجمالي المواد</p>
                <p class="font-bold text-2xl text-blue-600">{{ $itemsCount }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold mb-4">📦 المواد الموجودة في هذا المخزن</h3>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-right">#</th>
                        <th class="px-4 py-2 text-right">اسم المادة</th>
                        <th class="px-4 py-2 text-right">الكمية</th>
                        <th class="px-4 py-2 text-right">المورد</th>
                        <th class="px-4 py-2 text-right">تاريخ الصلاحية</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="px-4 py-2">{{ $item->ItemName }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded text-white {{ $item->Quantity < 10 ? 'bg-red-500' : 'bg-green-500' }}">
                                {{ $item->Quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $item->supplier->SupplierName ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $item->ExpiryDate ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            لا توجد مواد في هذا المخزن
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection