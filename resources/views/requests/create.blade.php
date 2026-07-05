@extends('layout')

@section('title', 'طلب جديد')
@section('header', 'طلب مادة جديدة')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">طلب مادة جديدة</h3>
        <div class="card-tools">
            <a href="{{ route('requests.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-right"></i> رجوع
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('requests.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>اسم القسم <span class="text-danger">*</span></label>
                        <input type="text" name="DepartmentName" value="{{ old('DepartmentName') }}" 
                               class="form-control" required>
                    </div>
                </div>
                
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
                        <label>الكمية المطلوبة <span class="text-danger">*</span></label>
                        <input type="number" name="RequestedQuantity" value="{{ old('RequestedQuantity') }}" 
                               class="form-control" required min="1">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label>مقدم الطلب <span class="text-danger">*</span></label>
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
                <i class="bi bi-send"></i> إرسال الطلب
            </button>
        </form>
    </div>
</div>
@endsection