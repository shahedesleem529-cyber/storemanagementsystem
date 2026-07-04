@extends('layout')

@section('title', 'المواد')
@section('header', 'قائمة المواد')

@section('content')
<div class="card-custom">
    <div class="d-flex justify-content-between mb-3">
        <h5>جميع المواد</h5>
        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">+ إضافة</a>
    </div>
    <table class="table table-bordered">
        <tr><th>#</th><th>الاسم</th><th>الكمية</th><th>المورد</th><th>المخزن</th><th>الإجراءات</th></tr>
        @forelse($items as $item)
        <tr>
            <td>{{ $item->ItemID }}</td>
            <td>{{ $item->ItemName }}</td>
            <td>{{ $item->Quantity }}</td>
            <td>{{ $item->supplier->SupplierName ?? '-' }}</td>
            <td>{{ $item->store->StoreName ?? '-' }}</td>
            <td>
                <a href="{{ route('items.edit', $item->ItemID) }}" class="btn btn-warning btn-sm">تعديل</a>
                <form action="{{ route('items.destroy', $item->ItemID) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('متأكد؟')">حذف</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">لا توجد مواد</td></tr>
        @endforelse
    </table>
    {{ $items->links() }}
</div>
@endsection