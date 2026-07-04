@extends('layout')

@section('title', 'المخازن')
@section('header', 'قائمة المخازن')

@section('content')
<div class="card-custom">
    <div class="d-flex justify-content-between mb-3">
        <h5>جميع المخازن</h5>
        <a href="{{ route('stores.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> إضافة مخزن
        </a>
    </div>

    <div class="row">
        @forelse($stores as $store)
        <div class="col-md-4">
            <div class="card-custom">
                <h5>{{ $store->StoreName }}</h5>
                <p>
                    <i class="fas fa-map-marker-alt"></i> {{ $store->Location ?? 'غير محدد' }}<br>
                    <i class="fas fa-user"></i> {{ $store->ManagerName ?? 'غير محدد' }}<br>
                    <i class="fas fa-phone"></i> {{ $store->ContactInfo ?? 'لا يوجد' }}
                </p>
                <div class="btn-group">
                    <a href="{{ route('stores.show', $store->StoreID) }}" class="btn btn-info btn-sm">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('stores.edit', $store->StoreID) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('stores.destroy', $store->StoreID) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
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
@endsection