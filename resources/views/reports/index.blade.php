@extends('layout')

@section('title', 'التقارير')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">📊 التقارير</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('reports.stock') }}" 
           class="border rounded-lg p-6 hover:shadow-lg transition text-center">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="text-lg font-bold">تقرير المخزون</h3>
            <p class="text-gray-600 text-sm">عرض حالة المخزون الحالية</p>
        </a>
        
        <a href="{{ route('reports.transactions') }}" 
           class="border rounded-lg p-6 hover:shadow-lg transition text-center">
            <div class="text-4xl mb-3">🔄</div>
            <h3 class="text-lg font-bold">تقرير الحركات</h3>
            <p class="text-gray-600 text-sm">عرض سجل الحركات</p>
        </a>
    </div>
</div>
@endsection