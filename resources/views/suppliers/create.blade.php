@extends('layout')

@section('title', 'إضافة مورد')
@section('header', 'إضافة مورد جديد')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">إضافة مورد جديد</h3>
        <div class="card-tools">
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المورد <span class="text-danger">*</span></label>
                        <input type="text" name="SupplierName" value="{{ old('SupplierName') }}" 
                               class="form-control" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>معلومات الاتصال</label>
                        <input type="text" name="ContactInfo" value="{{ old('ContactInfo') }}" 
                               class="form-control">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> حفظ
            </button>
        </form>
    </div>
</div>
@endsection