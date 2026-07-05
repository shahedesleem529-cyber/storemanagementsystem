@extends('layout')

@section('title', 'تسجيل حركة')
@section('header', 'تسجيل حركة جديدة')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">تسجيل حركة جديدة</h3>
        <div class="card-tools">
            <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('transactions.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>المادة <span class="text-danger">*</span></label>
                        <select name="ItemID" class="form-control" required>
                            <option value="">اختر المادة</option>
                            @foreach($items as $item)
                                <option value="{{ $item->ItemID }}" {{ old('ItemID') == $item->ItemID ? 'selected' : '' }}>
                                    {{ $item->ItemName }} (المتوفرة: {{ $item->Quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>نوع الحركة <span class="text-danger">*</span></label>
                        <select name="TransactionType" class="form-control" required>
                            <option value="IN" {{ old('TransactionType') == 'IN' ? 'selected' : '' }}>دخول</option>
                            <option value="OUT" {{ old('TransactionType') == 'OUT' ? 'selected' : '' }}>خروج</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>الكمية <span class="text-danger">*</span></label>
                        <input type="number" name="Quantity" value="{{ old('Quantity') }}" 
                               class="form-control" required min="1">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>المستخدم <span class="text-danger">*</span></label>
                        <select name="UserID" class="form-control" required>
                            <option value="">اختر المستخدم</option>
                            @foreach($users as $user)
                                <option value="{{ $user->UserID }}" {{ old('UserID') == $user->UserID ? 'selected' : '' }}>
                                    {{ $user->UserName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> تسجيل الحركة
            </button>
        </form>
    </div>
</div>
@endsection