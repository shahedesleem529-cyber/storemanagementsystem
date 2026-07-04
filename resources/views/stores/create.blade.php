@extends('layout')

@section('title', 'إضافة مخزن جديد')
@section('header', 'إضافة مخزن جديد')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">إضافة مخزن جديد</h3>
        <div class="card-tools">
            <a href="{{ route('stores.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('stores.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المخزن <span class="text-danger">*</span></label>
                        <input type="text" name="StoreName" value="{{ old('StoreName') }}" 
                               class="form-control @error('StoreName') is-invalid @enderror" required>
                        @error('StoreName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>الموقع</label>
                        <input type="text" name="Location" value="{{ old('Location') }}" 
                               class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المدير</label>
                        <input type="text" name="ManagerName" value="{{ old('ManagerName') }}" 
                               class="form-control">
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
                <i class="fas fa-save"></i> حفظ المخزن
            </button>
        </form>
    </div>
</div>
@endsection