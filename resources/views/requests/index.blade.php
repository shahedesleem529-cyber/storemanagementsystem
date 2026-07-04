@extends('layout')

@section('title', 'الطلبات')
@section('header', 'قائمة الطلبات')

@section('content')
<div class="card-custom">
    <div class="d-flex justify-content-between mb-3">
        <h5>جميع الطلبات</h5>
        <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm">+ طلب جديد</a>
    </div>
    <table class="table table-bordered">
        <tr><th>#</th><th>القسم</th><th>المادة</th><th>الكمية</th><th>الحالة</th><th>الإجراءات</th></tr>
        @forelse($requests as $request)
        <tr>
            <td>{{ $request->RequestID }}</td>
            <td>{{ $request->DepartmentName }}</td>
            <td>{{ $request->item->ItemName ?? '-' }}</td>
            <td>{{ $request->RequestedQuantity }}</td>
            <td>{{ $request->Status }}</td>
            <td>
                @if($request->Status == 'Pending')
                    <a href="{{ route('requests.approve', $request->RequestID) }}" class="btn btn-success btn-sm">موافقة</a>
                    <a href="{{ route('requests.reject', $request->RequestID) }}" class="btn btn-danger btn-sm">رفض</a>
                @else
                    <span class="text-muted">لا يمكن التعديل</span>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">لا توجد طلبات</td></tr>
        @endforelse
    </table>
    {{ $requests->links() }}
</div>
@endsection