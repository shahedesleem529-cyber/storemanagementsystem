@extends('layout')

@section('title', 'تفاصيل المخزن')
@section('header', 'تفاصيل المخزن: ' . $store->StoreName)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تفاصيل المخزن</h3>
        <div class="card-tools">
            <a href="{{ route('stores.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <strong>اسم المخزن:</strong> {{ $store->StoreName }}
            </div>
            <div class="col-md-6">
                <strong>الموقع:</strong> {{ $store->Location ?? 'غير محدد' }}
            </div>
            <div class="col-md-6">
                <strong>المدير:</strong> {{ $store->ManagerName ?? 'غير محدد' }}
            </div>
            <div class="col-md-6">
                <strong>معلومات الاتصال:</strong> {{ $store->ContactInfo ?? 'لا يوجد' }}
            </div>
            <div class="col-md-12 mt-3">
                <strong>عدد المواد:</strong> {{ $itemsCount }}
            </div>
        </div>
        
        <hr>
        
        <h5>المواد الموجودة في هذا المخزن</h5>
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>اسم المادة</th>
                    <th>الكمية</th>
                    <th>المورد</th>
                </tr>
            </thead>
            <tbody>
                @forelse($store->items as $item)
                <tr>
                    <td>{{ $item->ItemName }}</td>
                    <td>{{ $item->Quantity }}</td>
                    <td>{{ $item->supplier->SupplierName ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">لا توجد مواد في هذا المخزن</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection