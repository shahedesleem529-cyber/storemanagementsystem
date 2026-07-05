@extends('layout')

@section('title', 'تقرير الحركات')
@section('header', 'تقرير الحركات')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">سجل الحركات</h3>
        <div class="card-tools">
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>المادة</th>
                    <th>النوع</th>
                    <th>الكمية</th>
                    <th>التاريخ</th>
                    <th>المستخدم</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->TransactionID }}</td>
                    <td>{{ $transaction->item->ItemName ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $transaction->TransactionType == 'IN' ? 'bg-success' : 'bg-danger' }}">
                            {{ $transaction->TransactionType == 'IN' ? '📥 دخول' : '📤 خروج' }}
                        </span>
                    </td>
                    <td>{{ $transaction->Quantity }}</td>
                    <td>{{ $transaction->TransactionDate }}</td>
                    <td>{{ $transaction->user->UserName ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد حركات</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $transactions->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection