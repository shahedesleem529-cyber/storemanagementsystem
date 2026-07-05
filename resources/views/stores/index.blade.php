@extends('layout')

@section('title', 'المخازن')
@section('header', 'قائمة المخازن')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">جميع المخازن</h3>
        <div class="card-tools">
            <a href="{{ route('stores.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus"></i> إضافة مخزن
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            @forelse($stores as $store)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $store->StoreName }}</h5>
                        <p class="card-text">
                            <i class="bi bi-geo-alt"></i> {{ $store->Location ?? 'غير محدد' }}<br>
                            <i class="bi bi-person"></i> {{ $store->ManagerName ?? 'غير محدد' }}<br>
                            <i class="bi bi-telephone"></i> {{ $store->ContactInfo ?? 'لا يوجد' }}
                        </p>
                        <div class="btn-group">
                            <a href="{{ route('stores.show', $store->StoreID) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('stores.edit', $store->StoreID) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('stores.destroy', $store->StoreID) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">لا توجد مخازن مسجلة</div>
            </div>
            @endforelse
        </div>
        
        <div class="mt-3">
            {{ $stores->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection