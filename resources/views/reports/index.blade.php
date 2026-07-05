@extends('layout')

@section('title', 'التقارير')
@section('header', 'التقارير')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-box fs-1 text-primary"></i>
                <h5 class="card-title mt-3">تقرير المخزون</h5>
                <p class="card-text">عرض حالة المخزون الحالية</p>
                <a href="{{ route('reports.stock') }}" class="btn btn-primary">
                    عرض التقرير <i class="bi bi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-arrow-left-right fs-1 text-success"></i>
                <h5 class="card-title mt-3">تقرير الحركات</h5>
                <p class="card-text">عرض سجل الحركات</p>
                <a href="{{ route('reports.transactions') }}" class="btn btn-success">
                    عرض التقرير <i class="bi bi-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection