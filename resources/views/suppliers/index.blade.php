@extends('layout')

@section('title', 'الموردين')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">قائمة الموردين</h2>
            <a href="{{ route('suppliers.create') }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + إضافة مورد جديد
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-right">#</th>
                        <th class="px-4 py-2 text-right">اسم المورد</th>
                        <th class="px-4 py-2 text-right">معلومات الاتصال</th>
                        <th class="px-4 py-2 text-right">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $supplier)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $supplier->SupplierID }}</td>
                        <td class="px-4 py-2">{{ $supplier->SupplierName }}</td>
                        <td class="px-4 py-2">{{ $supplier->ContactInfo ?? '-' }}</td>
                        <td class="px-4 py-2">
                            <a href="{{ route('suppliers.edit', $supplier->SupplierID) }}" 
                               class="text-blue-600 hover:text-blue-800 mr-2">تعديل</a>
                            
                            <form action="{{ route('suppliers.destroy', $supplier->SupplierID) }}" 
                                  method="POST" 
                                  class="inline"
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا المورد؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">حذف</button>
                            </form>
                         </td>
                     </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                            لا توجد موردين مسجلين
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection