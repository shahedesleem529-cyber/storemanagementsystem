@extends('layout')

@section('title', 'تقرير المخزون')
@section('header', 'تقرير المخزون')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تقرير المخزون الحالي</h3>
        <div class="card-tools">
            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $totalItems }}</h3>
                        <p>إجمالي المواد</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-box"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $totalQuantity }}</h3>
                        <p>إجمالي الكمية</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-bar-chart"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $lowStock }}</h3>
                        <p>مواد منخفضة (أقل من 10)</p>
                    </div>
                    <div class="icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>اسم المادة</th>
                    <th>الكمية</th>
                    <th>المخزن</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td>{{ $item->ItemName }}</td>
                    <td>{{ $item->Quantity }}</td>
                    <td>{{ $item->store->StoreName ?? '-' }}</td>
                    <td>
                        @if($item->Quantity < 10)
                            <span class="badge bg-danger">⚠️ منخفض</span>
                        @else
                            <span class="badge bg-success">✅ متوفر</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">لا توجد مواد</td>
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