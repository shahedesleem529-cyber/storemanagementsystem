@extends('layout')

@section('title', 'لوحة التحكم')
@section('header', 'لوحة التحكم')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card-custom text-center">
            <h3>{{ $totalItems }}</h3>
            <p>إجمالي المواد</p>
            <a href="{{ route('items.index') }}" class="btn btn-sm btn-primary">عرض</a>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom text-center">
            <h3>{{ number_format($totalQuantity) }}</h3>
            <p>إجمالي الكمية</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom text-center">
            <h3>{{ $lowStockItems }}</h3>
            <p>مواد منخفضة</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-custom text-center">
            <h3>{{ $expiredItems }}</h3>
            <p>مواد منتهية</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card-custom">
            <h5>أحدث المواد</h5>
            <table class="table table-bordered">
                <tr><th>الاسم</th><th>الكمية</th></tr>
                @foreach($recentItems as $item)
                <tr><td>{{ $item->ItemName }}</td><td>{{ $item->Quantity }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-custom">
            <h5>أحدث الطلبات</h5>
            <table class="table table-bordered">
                <tr><th>القسم</th><th>الحالة</th></tr>
                @foreach($recentRequests as $request)
                <tr><td>{{ $request->DepartmentName }}</td><td>{{ $request->Status }}</td></tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection