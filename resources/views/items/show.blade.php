@extends('layout')

@section('title', 'تفاصيل المادة')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">📦 تفاصيل المادة: {{ $item->ItemName }}</h2>
            <div class="space-x-2 space-x-reverse">
                <a href="{{ route('items.edit', $item->ItemID) }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                    تعديل
                </a>
                <a href="{{ route('items.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    رجوع
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">اسم المادة</p>
                <p class="font-bold text-lg">{{ $item->ItemName }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">الكمية</p>
                <p class="font-bold text-lg">
                    <span class="px-2 py-1 rounded text-white {{ $item->Quantity < 10 ? 'bg-red-500' : 'bg-green-500' }}">
                        {{ $item->Quantity }}
                    </span>
                </p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">تاريخ الإضافة</p>
                <p class="font-bold">{{ $item->EntryDate ?? '-' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">تاريخ الصلاحية</p>
                <p class="font-bold">{{ $item->ExpiryDate ?? '-' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">المورد</p>
                <p class="font-bold">{{ $item->supplier->SupplierName ?? '-' }}</p>
            </div>
            <div class="border rounded-lg p-4 bg-gray-50">
                <p class="text-gray-600 text-sm">المخزن</p>
                <p class="font-bold">{{ $item->store->StoreName ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection