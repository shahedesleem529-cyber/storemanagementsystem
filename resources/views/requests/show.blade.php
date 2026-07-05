@extends('layout')

@section('title', 'تفاصيل الطلب')
@section('header', 'تفاصيل الطلب #' . $request->RequestID)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تفاصيل الطلب</h3>
        <div class="card-tools">
            <a href="{{ route('requests.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <strong>القسم:</strong> {{ $request->DepartmentName }}
            </div>
            <div class="col-md-6">
                <strong>المادة:</strong> {{ $request->item->ItemName ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>الكمية المطلوبة:</strong> {{ $request->RequestedQuantity }}
            </div>
            <div class="col-md-6">
                <strong>الحالة:</strong>
                @if($request->Status == 'Pending')
                    <span class="badge bg-warning">قيد الانتظار</span>
                @elseif($request->Status == 'Approved')
                    <span class="badge bg-success">تمت الموافقة</span>
                @else
                    <span class="badge bg-danger">مرفوض</span>
                @endif
            </div>
            <div class="col-md-6">
                <strong>تاريخ الطلب:</strong> {{ $request->RequestDate }}
            </div>
            <div class="col-md-6">
                <strong>مقدم الطلب:</strong> {{ $request->user->UserName ?? '-' }}
            </div>
        </div>
    </div>
</div>
@endsection