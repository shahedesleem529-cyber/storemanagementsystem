@extends('layout')

@section('title', 'تعديل مادة')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">تعديل المادة: {{ $item->ItemName }}</h2>
            <a href="{{ route('items.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                رجوع
            </a>
        </div>

        <form action="{{ route('items.update', $item->ItemID) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- اسم المادة -->
                <div>
                    <label class="block text-gray-700 mb-2">اسم المادة <span class="text-red-500">*</span></label>
                    <input type="text" 
                           name="ItemName" 
                           value="{{ old('ItemName', $item->ItemName) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500 @error('ItemName') border-red-500 @enderror"
                           required>
                    @error('ItemName')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- الكمية -->
                <div>
                    <label class="block text-gray-700 mb-2">الكمية <span class="text-red-500">*</span></label>
                    <input type="number" 
                           name="Quantity" 
                           value="{{ old('Quantity', $item->Quantity) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500 @error('Quantity') border-red-500 @enderror"
                           required>
                    @error('Quantity')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- تاريخ الإضافة -->
                <div>
                    <label class="block text-gray-700 mb-2">تاريخ الإضافة</label>
                    <input type="date" 
                           name="EntryDate" 
                           value="{{ old('EntryDate', $item->EntryDate) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>

                <!-- تاريخ الصلاحية -->
                <div>
                    <label class="block text-gray-700 mb-2">تاريخ الصلاحية</label>
                    <input type="date" 
                           name="ExpiryDate" 
                           value="{{ old('ExpiryDate', $item->ExpiryDate) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>

                <!-- المورد -->
                <div>
                    <label class="block text-gray-700 mb-2">المورد</label>
                    <select name="SupplierID" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                        <option value="">اختر المورد</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->SupplierID }}" 
                                {{ old('SupplierID', $item->SupplierID) == $supplier->SupplierID ? 'selected' : '' }}>
                                {{ $supplier->SupplierName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- المخزن -->
                <div>
                    <label class="block text-gray-700 mb-2">المخزن</label>
                    <select name="StoreID" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                        <option value="">اختر المخزن</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->StoreID }}" 
                                {{ old('StoreID', $item->StoreID) == $store->StoreID ? 'selected' : '' }}>
                                {{ $store->StoreName }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                    تحديث المادة
                </button>
            </div>
        </form>
    </div>
</div>
@endsection