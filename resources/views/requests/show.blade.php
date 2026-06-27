@extends('layout')

@section('title', 'تفاصيل الطلب')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">📝 تفاصيل الطلب #{{ $request->RequestID }}</h2>
        <a href="{{ route('requests.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            رجوع
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">القسم</p>
            <p class="font-bold">{{ $request->DepartmentName }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">المادة</p>
            <p class="font-bold">{{ $request->item->ItemName ?? '-' }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">الكمية المطلوبة</p>
            <p class="font-bold">{{ $request->RequestedQuantity }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">الحالة</p>
            <p class="font-bold">
                @if($request->Status == 'Pending')
                    <span class="px-2 py-1 rounded text-white bg-yellow-500">قيد الانتظار</span>
                @elseif($request->Status == 'Approved')
                    <span class="px-2 py-1 rounded text-white bg-green-500">تمت الموافقة</span>
                @else
                    <span class="px-2 py-1 rounded text-white bg-red-500">مرفوض</span>
                @endif
            </p>
        </div>
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">تاريخ الطلب</p>
            <p class="font-bold">{{ $request->RequestDate }}</p>
        </div>
        <div class="border rounded-lg p-4 bg-gray-50">
            <p class="text-gray-600 text-sm">مقدم الطلب</p>
            <p class="font-bold">{{ $request->user->UserName ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection