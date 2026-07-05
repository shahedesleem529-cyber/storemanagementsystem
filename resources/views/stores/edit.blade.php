@extends('layout')

@section('title', 'تعديل مخزن')
@section('header', 'تعديل المخزن: ' . $store->StoreName)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تعديل المخزن</h3>
        <div class="card-tools">
            <a href="{{ route('stores.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('stores.update', $store->StoreID) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المخزن <span class="text-danger">*</span></label>
                        <input type="text" name="StoreName" value="{{ old('StoreName', $store->StoreName) }}" 
                               class="form-control" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>الموقع</label>
                        <input type="text" name="Location" value="{{ old('Location', $store->Location) }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المدير</label>
                        <input type="text" name="ManagerName" value="{{ old('ManagerName', $store->ManagerName) }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>معلومات الاتصال</label>
                        <input type="text" name="ContactInfo" value="{{ old('ContactInfo', $store->ContactInfo) }}" 
                               class="form-control">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> تحديث
            </button>
        </form>
    </div>
</div>
@endsection