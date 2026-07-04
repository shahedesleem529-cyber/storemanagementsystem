@extends('layout')

@section('title', 'تقرير الحركات')
@section('header', 'تقرير الحركات')

@section('content')
<div class="card-custom">
    <div class="d-flex justify-content-between mb-3">
        <h5>سجل الحركات</h5>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>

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
                    @if($transaction->TransactionType == 'IN')
                        <span class="badge bg-success">📥 دخول</span>
                    @else
                        <span class="badge bg-danger">📤 خروج</span>
                    @endif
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

    <!-- Pagination -->
    <div class="mt-3">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
</div>
@endsection