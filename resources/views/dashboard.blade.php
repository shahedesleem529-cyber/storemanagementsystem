@extends('layout')

@section('title', 'لوحة التحكم')
@section('header', 'لوحة التحكم')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalItems }}</h3>
                <p>إجمالي المواد</p>
            </div>
            <div class="icon">
                <i class="bi bi-box"></i>
            </div>
            <a href="{{ route('items.index') }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ number_format($totalQuantity) }}</h3>
                <p>إجمالي الكمية</p>
            </div>
            <div class="icon">
                <i class="bi bi-bar-chart"></i>
            </div>
            <a href="{{ route('items.index') }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $lowStockItems }}</h3>
                <p>مواد منخفضة</p>
            </div>
            <div class="icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <a href="{{ route('items.index', ['low_stock' => 1]) }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $expiredItems }}</h3>
                <p>مواد منتهية</p>
            </div>
            <div class="icon">
                <i class="bi bi-clock"></i>
            </div>
            <a href="{{ route('items.index') }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>

@auth
    @if(Auth::user()->Role == 'Manager')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <a href="{{ route('reports.index') }}" class="btn btn-warning btn-lg">
                        <i class="bi bi-bar-chart"></i> الذهاب إلى التقارير
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
@endauth

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalTransactions }}</h3>
                <p>الحركات الكلية</p>
            </div>
            <div class="icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <div class="small-box-footer">
                <span class="text-success">دخول: {{ $totalIn }}</span>
                <span class="text-danger ms-3">خروج: {{ $totalOut }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $pendingRequests }}</h3>
                <p>طلبات معلقة</p>
            </div>
            <div class="icon">
                <i class="bi bi-clock"></i>
            </div>
            <div class="small-box-footer">
                <span class="text-success">موافقة: {{ $approvedRequests }}</span>
                <span class="text-danger ms-3">مرفوض: {{ $rejectedRequests }}</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-secondary">
            <div class="inner">
                <h3>{{ $totalSuppliers }}</h3>
                <p>الموردين</p>
            </div>
            <div class="icon">
                <i class="bi bi-truck"></i>
            </div>
            <a href="{{ route('suppliers.index') }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-dark">
            <div class="inner">
                <h3>{{ $totalStores }}</h3>
                <p>المخازن</p>
            </div>
            <div class="icon">
                <i class="bi bi-warehouse"></i>
            </div>
            <a href="{{ route('stores.index') }}" class="small-box-footer">
                عرض التفاصيل <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">المواد حسب المخازن</h3>
            </div>
            <div class="card-body">
                @foreach($itemsByStore as $store)
                <div class="mb-3">
                    <label>{{ $store->StoreName }}</label>
                    <div class="progress">
                        @php
                            $maxItems = $itemsByStore->max('items_count') ?: 1;
                            $percentage = ($store->items_count / $maxItems) * 100;
                        @endphp
                        <div class="progress-bar bg-primary" style="width: {{ $percentage }}%">
                            {{ $store->items_count }} مادة
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">آخر 7 أيام - الحركات اليومية</h3>
            </div>
            <div class="card-body">
                @foreach($dailyTransactions as $day)
                <div class="mb-3">
                    <label>{{ $day->date }}</label>
                    <div class="row">
                        <div class="col-6">
                            <div class="progress">
                                @php
                                    $maxDaily = max($day->total_in, $day->total_out) ?: 1;
                                    $inPercent = ($day->total_in / $maxDaily) * 100;
                                @endphp
                                <div class="progress-bar bg-success" style="width: {{ $inPercent }}%">
                                    دخول: {{ $day->total_in }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="progress">
                                @php
                                    $outPercent = ($day->total_out / $maxDaily) * 100;
                                @endphp
                                <div class="progress-bar bg-danger" style="width: {{ $outPercent }}%">
                                    خروج: {{ $day->total_out }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">أحدث المواد</h3>
                <div class="card-tools">
                    <a href="{{ route('items.index') }}" class="btn btn-sm btn-primary">
                        عرض الكل <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الكمية</th>
                            <th>المخزن</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentItems as $item)
                        <tr>
                            <td>{{ $item->ItemName }}</td>
                            <td>
                                <span class="badge {{ $item->Quantity < 10 ? 'bg-danger' : 'bg-success' }}">
                                    {{ $item->Quantity }}
                                </span>
                            </td>
                            <td>{{ $item->store->StoreName ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">أحدث الطلبات</h3>
                <div class="card-tools">
                    <a href="{{ route('requests.index') }}" class="btn btn-sm btn-primary">
                        عرض الكل <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>القسم</th>
                            <th>المادة</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRequests as $request)
                        <tr>
                            <td>{{ $request->DepartmentName }}</td>
                            <td>{{ $request->item->ItemName ?? '-' }}</td>
                            <td>
                                @if($request->Status == 'Pending')
                                    <span class="badge bg-warning">معلق</span>
                                @elseif($request->Status == 'Approved')
                                    <span class="badge bg-success">موافق</span>
                                @else
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection