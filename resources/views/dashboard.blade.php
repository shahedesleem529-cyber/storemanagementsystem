@extends('layout')

@section('title', 'لوحة التحكم')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">لوحة التحكم</h2>
    <p class="text-gray-600">مرحباً بك في نظام إدارة المخزون</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-blue-100 p-4 rounded">
            <p class="text-blue-800">عدد المواد</p>
            <p class="text-2xl font-bold">{{ \App\Models\Item::count() }}</p>
        </div>
        <div class="bg-green-100 p-4 rounded">
            <p class="text-green-800">إجمالي الكمية</p>
            <p class="text-2xl font-bold">{{ \App\Models\Item::sum('Quantity') }}</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded">
            <p class="text-yellow-800">الحركات</p>
            <p class="text-2xl font-bold">{{ \App\Models\Transaction::count() }}</p>
        </div>
    </div>
</div>
@endsection
