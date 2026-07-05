@extends('layout')

@section('title', 'تفاصيل المادة')
@section('header', 'تفاصيل المادة: ' . $item->ItemName)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تفاصيل المادة</h3>
        <div class="card-tools">
            <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <strong>اسم المادة:</strong> {{ $item->ItemName }}
            </div>
            <div class="col-md-6">
                <strong>الكمية:</strong> {{ $item->Quantity }}
            </div>
            <div class="col-md-6">
                <strong>تاريخ الإضافة:</strong> {{ $item->EntryDate ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>تاريخ الصلاحية:</strong> {{ $item->ExpiryDate ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>المورد:</strong> {{ $item->supplier->SupplierName ?? '-' }}
            </div>
            <div class="col-md-6">
                <strong>المخزن:</strong> {{ $item->store->StoreName ?? '-' }}
            </div>
        </div>
    </div>
</div>
@endsection