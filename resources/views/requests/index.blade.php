@extends('layout')

@section('title', 'الطلبات')
@section('header', 'قائمة الطلبات')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">جميع الطلبات</h3>
        <div class="card-tools">
            <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> طلب جديد
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>القسم</th>
                    <th>المادة</th>
                    <th>الكمية</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>مقدم الطلب</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td>{{ $request->RequestID }}</td>
                    <td>{{ $request->DepartmentName }}</td>
                    <td>{{ $request->item->ItemName ?? '-' }}</td>
                    <td>{{ $request->RequestedQuantity }}</td>
                    <td>
                        @if($request->Status == 'Pending')
                            <span class="badge bg-warning">⏳ قيد الانتظار</span>
                        @elseif($request->Status == 'Approved')
                            <span class="badge bg-success">✅ تمت الموافقة</span>
                        @else
                            <span class="badge bg-danger">❌ مرفوض</span>
                        @endif
                    </td>
                    <td>{{ $request->RequestDate }}</td>
                    <td>{{ $request->user->UserName ?? '-' }}</td>
                    <td>
                        @if($request->Status == 'Pending')
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('requests.approve', $request->RequestID) }}" 
                                   class="btn btn-success"
                                   onclick="return confirm('هل أنت متأكد من الموافقة؟')">
                                    <i class="bi bi-check"></i> موافقة
                                </a>
                                <a href="{{ route('requests.reject', $request->RequestID) }}" 
                                   class="btn btn-danger"
                                   onclick="return confirm('هل أنت متأكد من الرفض؟')">
                                    <i class="bi bi-x"></i> رفض
                                </a>
                            </div>
                        @else
                            <span class="badge bg-secondary">لا يمكن التعديل</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد طلبات مسجلة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $requests->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection