@extends('layout')

@section('title', 'الحركات')
@section('header', 'سجل الحركات')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">جميع الحركات</h3>
        <div class="card-tools">
            <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> تسجيل حركة جديدة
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
                        <span class="badge {{ $transaction->TransactionType == 'IN' ? 'badge-success' : 'badge-danger' }}">
                            {{ $transaction->TransactionType == 'IN' ? 'دخول' : 'خروج' }}
                        </span>
                    </td>
                    <td>{{ $transaction->Quantity }}</td>
                    <td>{{ $transaction->TransactionDate }}</td>
                    <td>{{ $transaction->user->UserName ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">لا توجد حركات مسجلة</td>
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