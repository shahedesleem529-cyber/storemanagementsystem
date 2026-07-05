@extends('layout')

@section('title', 'المواد')
@section('header', 'قائمة المواد')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">جميع المواد</h3>
        <div class="card-tools">
            <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> إضافة مادة
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('items.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-3">
                    <input type="text" name="search" placeholder="بحث باسم المادة..." 
                           value="{{ request('search') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <select name="store_id" class="form-control">
                        <option value="">جميع المخازن</option>
                        @foreach($stores as $store)
                            <option value="{{ $store->StoreID }}" {{ request('store_id') == $store->StoreID ? 'selected' : '' }}>
                                {{ $store->StoreName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="supplier_id" class="form-control">
                        <option value="">جميع الموردين</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->SupplierID }}" {{ request('supplier_id') == $supplier->SupplierID ? 'selected' : '' }}>
                                {{ $supplier->SupplierName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الصورة</th>
                    <th>اسم المادة</th>
                    <th>الكمية</th>
                    <th>تاريخ الصلاحية</th>
                    <th>المورد</th>
                    <th>المخزن</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->ItemID }}</td>
                    <td>
                        @if($item->image)
                            <img src="{{ asset($item->image) }}" alt="صورة" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                        @else
                            <span class="text-muted">لا توجد صورة</span>
                        @endif
                    </td>
                    <td>{{ $item->ItemName }}</td>
                    <td>
                        <span class="badge {{ $item->Quantity < 10 ? 'bg-danger' : 'bg-success' }}">
                            {{ $item->Quantity }}
                        </span>
                    </td>
                    <td>{{ $item->ExpiryDate ?? '-' }}</td>
                    <td>{{ $item->supplier->SupplierName ?? '-' }}</td>
                    <td>{{ $item->store->StoreName ?? '-' }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('items.edit', $item->ItemID) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('items.destroy', $item->ItemID) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد مواد مسجلة</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="mt-3">
            {{ $items->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection