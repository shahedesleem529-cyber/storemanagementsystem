@extends('layout')

@section('title', 'تقرير الحركات')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">🔄 تقرير الحركات</h2>
        <a href="{{ route('reports.index') }}" 
           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            رجوع
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 text-right">#</th>
                    <th class="px-4 py-2 text-right">المادة</th>
                    <th class="px-4 py-2 text-right">النوع</th>
                    <th class="px-4 py-2 text-right">الكمية</th>
                    <th class="px-4 py-2 text-right">التاريخ</th>
                    <th class="px-4 py-2 text-right">المستخدم</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $transaction->TransactionID }}</td>
                    <td class="px-4 py-2">{{ $transaction->item->ItemName ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 rounded text-white {{ $transaction->TransactionType == 'IN' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ $transaction->TransactionType == 'IN' ? '📥 دخول' : '📤 خروج' }}
                        </span>
                    </td>
                    <td class="px-4 py-2">{{ $transaction->Quantity }}</td>
                    <td class="px-4 py-2">{{ $transaction->TransactionDate }}</td>
                    <td class="px-4 py-2">{{ $transaction->user->UserName ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">لا توجد حركات</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection