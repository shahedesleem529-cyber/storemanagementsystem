@extends('layout')

@section('title', 'تعديل مادة')
@section('header', 'تعديل المادة: ' . $item->ItemName)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تعديل المادة</h3>
        <div class="card-tools">
            <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('items.update', $item->ItemID) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم المادة <span class="text-danger">*</span></label>
                        <input type="text" name="ItemName" value="{{ old('ItemName', $item->ItemName) }}" 
                               class="form-control @error('ItemName') is-invalid @enderror" required>
                        @error('ItemName')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>الكمية <span class="text-danger">*</span></label>
                        <input type="number" name="Quantity" value="{{ old('Quantity', $item->Quantity) }}" 
                               class="form-control @error('Quantity') is-invalid @enderror" required>
                        @error('Quantity')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>تاريخ الإضافة</label>
                        <input type="date" name="EntryDate" value="{{ old('EntryDate', $item->EntryDate) }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>تاريخ الصلاحية</label>
                        <input type="date" name="ExpiryDate" value="{{ old('ExpiryDate', $item->ExpiryDate) }}" 
                               class="form-control">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>المورد</label>
                        <select name="SupplierID" class="form-control">
                            <option value="">اختر المورد</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->SupplierID }}" {{ old('SupplierID', $item->SupplierID) == $supplier->SupplierID ? 'selected' : '' }}>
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
                                <option value="{{ $store->StoreID }}" {{ old('StoreID', $item->StoreID) == $store->StoreID ? 'selected' : '' }}>
                                    {{ $store->StoreName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> تحديث
            </button>
        </form>
    </div>
</div>
@endsection