@extends('layout')

@section('title', 'المخازن')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">قائمة المخازن</h2>
            <a href="{{ route('stores.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">+ إضافة مخزن جديد</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($stores as $store)
            <div class="border rounded-lg p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-3">
                    <div class="text-4xl">🏪</div>
                    <div class="flex space-x-2 space-x-reverse">
                        <a href="{{ route('stores.show', $store->StoreID) }}" class="text-green-600 hover:text-green-800">عرض</a>
                        <a href="{{ route('stores.edit', $store->StoreID) }}" class="text-blue-600 hover:text-blue-800">تعديل</a>
                        <form action="{{ route('stores.destroy', $store->StoreID) }}" method="POST" class="inline" onsubmit="return confirm('هل أنت متأكد؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                        </form>
                    </div>
                </div>
                <h3 class="text-lg font-bold mb-2">{{ $store->StoreName }}</h3>
                <p class="text-gray-600 text-sm mb-1">📍 {{ $store->Location ?? 'موقع غير محدد' }}</p>
                <p class="text-gray-600 text-sm mb-1">👤 مدير: {{ $store->ManagerName ?? 'غير محدد' }}</p>
                <p class="text-gray-600 text-sm">📞 {{ $store->ContactInfo ?? 'لا يوجد' }}</p>
                <div class="mt-3 pt-3 border-t">
                    <div class="flex justify-between text-sm">
                        <span>📦 عدد المواد: {{ $store->items_count }}</span>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-8 text-gray-500">
                لا توجد مخازن مسجلة
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection