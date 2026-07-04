@extends('layout')

@section('title', 'التقارير')
@section('header', 'التقارير')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-body text-center">
                <i class="fas fa-box fa-3x text-primary mb-3"></i>
                <h5 class="card-title">تقرير المخزون</h5>
                <p class="card-text">عرض حالة المخزون الحالية</p>
                <a href="{{ route('reports.stock') }}" class="btn btn-primary">
                    عرض التقرير <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-custom">
            <div class="card-body text-center">
                <i class="fas fa-exchange-alt fa-3x text-success mb-3"></i>
                <h5 class="card-title">تقرير الحركات</h5>
                <p class="card-text">عرض سجل الحركات</p>
                <a href="{{ route('reports.transactions') }}" class="btn btn-success">
                    عرض التقرير <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection