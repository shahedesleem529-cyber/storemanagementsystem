@extends('layout')

@section('title', 'تعديل مورد')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">تعديل المورد: {{ $supplier->SupplierName }}</h2>
            <a href="{{ route('suppliers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">رجوع</a>
        </div>

        <form action="{{ route('suppliers.update', $supplier->SupplierID) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 mb-2">اسم المورد <span class="text-red-500">*</span></label>
                    <input type="text" name="SupplierName" value="{{ old('SupplierName', $supplier->SupplierName) }}" class="w-full border rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">معلومات الاتصال</label>
                    <input type="text" name="ContactInfo" value="{{ old('ContactInfo', $supplier->ContactInfo) }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded">تحديث</button>
            </div>
        </form>
    </div>
</div>
@endsection