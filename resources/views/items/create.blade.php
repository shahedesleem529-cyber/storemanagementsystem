@extends('layout')

@section('title', 'إضافة مادة')
@section('header', 'إضافة مادة جديدة')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">إضافة مادة جديدة</h3>
        <div class="card-tools">
            <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المادة <span class="text-danger">*</span></label>
                        <input type="text" name="ItemName" value="{{ old('ItemName') }}" 
                               class="form-control @error('ItemName') is-invalid @enderror" required>
                        @error('ItemName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>الكمية <span class="text-danger">*</span></label>
                        <input type="number" name="Quantity" value="{{ old('Quantity') }}" 
                               class="form-control @error('Quantity') is-invalid @enderror" required>
                        @error('Quantity')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>تاريخ الإضافة</label>
                        <input type="date" name="EntryDate" value="{{ old('EntryDate') }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>تاريخ الصلاحية</label>
                        <input type="date" name="ExpiryDate" value="{{ old('ExpiryDate') }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>المورد</label>
                        <select name="SupplierID" class="form-control">
                            <option value="">اختر المورد</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->SupplierID }}" {{ old('SupplierID') == $supplier->SupplierID ? 'selected' : '' }}>
                                    {{ $supplier->SupplierName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>المخزن</label>
                        <select name="StoreID" class="form-control">
                            <option value="">اختر المخزن</option>
                            @foreach($stores as $store)
                                <option value="{{ $store->StoreID }}" {{ old('StoreID') == $store->StoreID ? 'selected' : '' }}>
                                    {{ $store->StoreName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- ===== حقل رفع الصورة ===== -->
                <div class="col-md-6">
                    <div class="form-group">
                        <label>صورة المادة</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">الصيغ المسموحة: jpeg, png, jpg, gif, svg (الحد الأقصى: 2MB)</small>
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