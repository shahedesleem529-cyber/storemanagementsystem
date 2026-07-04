@extends('layout')

@section('title', 'الموردين')
@section('header', 'قائمة الموردين')

@section('content')
<div class="card-custom">
    <div class="d-flex justify-content-between mb-3">
        <h5>جميع الموردين</h5>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> إضافة مورد
        </a>
    </div>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم المورد</th>
                <th>معلومات الاتصال</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td>{{ $supplier->SupplierID }}</td>
                <td>{{ $supplier->SupplierName }}</td>
                <td>{{ $supplier->ContactInfo ?? '-' }}</td>
                <td>
                    <div class="btn-group">
                        <a href="{{ route('suppliers.edit', $supplier->SupplierID) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier->SupplierID) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المورد؟')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">لا توجد موردين مسجلين</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $suppliers->appends(request()->query())->links() }}
    </div>
</div>
@endsection