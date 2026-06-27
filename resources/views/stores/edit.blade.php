@extends('layout')

@section('title', 'تعديل المخزن')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">✏️ تعديل المخزن: {{ $store->StoreName }}</h2>
            <a href="{{ route('stores.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                رجوع
            </a>
        </div>

        <form action="{{ route('stores.update', $store->StoreID) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- اسم المخزن -->
                <div>
                    <label class="block text-gray-700 mb-2">اسم المخزن <span class="text-red-500">*</span></label>
                    <input type="text" 
                           name="StoreName" 
                           value="{{ old('StoreName', $store->StoreName) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500 @error('StoreName') border-red-500 @enderror"
                           required>
                    @error('StoreName')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- الموقع -->
                <div>
                    <label class="block text-gray-700 mb-2">الموقع</label>
                    <input type="text" 
                           name="Location" 
                           value="{{ old('Location', $store->Location) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>

                <!-- اسم المدير -->
                <div>
                    <label class="block text-gray-700 mb-2">اسم المدير</label>
                    <input type="text" 
                           name="ManagerName" 
                           value="{{ old('ManagerName', $store->ManagerName) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>

                <!-- معلومات الاتصال -->
                <div>
                    <label class="block text-gray-700 mb-2">معلومات الاتصال</label>
                    <input type="text" 
                           name="ContactInfo" 
                           value="{{ old('ContactInfo', $store->ContactInfo) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">
                    تحديث المخزن
                </button>
            </div>
        </form>
    </div>
</div>
@endsection