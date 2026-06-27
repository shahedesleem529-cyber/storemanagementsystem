@extends('layout')

@section('title', 'تقرير المخزون')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">📦 تقرير المخزون</h2>
        <a href="{{ route('reports.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            رجوع
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="border rounded-lg p-4 bg-blue-50">
            <p class="text-gray-600">إجمالي المواد</p>
            <p class="text-2xl font-bold text-blue-600">{{ $totalItems }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-green-50">
            <p class="text-gray-600">إجمالي الكمية</p>
            <p class="text-2xl font-bold text-green-600">{{ $totalQuantity }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-red-50">
            <p class="text-gray-600">مواد منخفضة (أقل من 10)</p>
            <p class="text-2xl font-bold text-red-600">{{ $lowStock }}</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 text-right">اسم المادة</th>
                    <th class="px-4 py-2 text-right">الكمية</th>
                    <th class="px-4 py-2 text-right">المخزن</th>
                    <th class="px-4 py-2 text-right">الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $item->ItemName }}</td>
                    <td class="px-4 py-2">{{ $item->Quantity }}</td>
                    <td class="px-4 py-2">{{ $item->store->StoreName ?? '-' }}</td>
                    <td class="px-4 py-2">
                        @if($item->Quantity < 10)
                            <span class="px-2 py-1 rounded text-white bg-red-500">⚠️ منخفض</span>
                        @else
                            <span class="px-2 py-1 rounded text-white bg-green-500">✅ متوفر</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-8 text-center text-gray-500">لا توجد مواد</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection