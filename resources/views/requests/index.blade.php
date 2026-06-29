@extends('layout')

@section('title', 'الطلبات')

@section('content')
<div class="bg-white rounded-lg shadow">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">طلبات المواد</h2>
            <a href="{{ route('requests.create') }}" 
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                + طلب جديد
            </a>
        </div>

        <!-- ===== خيار تغيير عدد العناصر (Pagination) ===== -->
        <div class="flex justify-between items-center mb-4 flex-wrap">
            <div class="flex items-center mb-2">
                <span class="ml-2">عرض</span>
                <select name="per_page" onchange="window.location.href=this.value" 
                        class="border rounded px-2 py-1 mx-2">
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}" 
                            {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 25]) }}" 
                            {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" 
                            {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="{{ request()->fullUrlWithQuery(['per_page' => 100]) }}" 
                            {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
                <span>عنصر في الصفحة</span>
            </div>
            <div>
                {{ $requests->appends(request()->query())->links() }}
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-right">#</th>
                        <th class="px-4 py-2 text-right">القسم</th>
                        <th class="px-4 py-2 text-right">المادة</th>
                        <th class="px-4 py-2 text-right">الكمية المطلوبة</th>
                        <th class="px-4 py-2 text-right">الحالة</th>
                        <th class="px-4 py-2 text-right">تاريخ الطلب</th>
                        <th class="px-4 py-2 text-right">مقدم الطلب</th>
                        <th class="px-4 py-2 text-right">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $request->RequestID }}</td>
                        <td class="px-4 py-2">{{ $request->DepartmentName }}</td>
                        <td class="px-4 py-2">{{ $request->item->ItemName ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $request->RequestedQuantity }}</td>
                        <td class="px-4 py-2">
                            @if($request->Status == 'Pending')
                                <span class="px-2 py-1 rounded text-white bg-yellow-500">قيد الانتظار</span>
                            @elseif($request->Status == 'Approved')
                                <span class="px-2 py-1 rounded text-white bg-green-500">تمت الموافقة</span>
                            @else
                                <span class="px-2 py-1 rounded text-white bg-red-500">مرفوض</span>
                            @endif
                        </td>
                        <td class="px-4 py-2">{{ $request->RequestDate }}</td>
                        <td class="px-4 py-2">{{ $request->user->UserName ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @if($request->Status == 'Pending')
                                <a href="{{ route('requests.approve', $request->RequestID) }}" 
                                   class="text-green-600 hover:text-green-800 mr-2"
                                   onclick="return confirm('هل أنت متأكد من الموافقة على هذا الطلب؟')">
                                    موافقة
                                </a>
                                <a href="{{ route('requests.reject', $request->RequestID) }}" 
                                   class="text-red-600 hover:text-red-800"
                                   onclick="return confirm('هل أنت متأكد من رفض هذا الطلب؟')">
                                    رفض
                                </a>
                            @else
                                <span class="text-gray-400">لا يمكن التعديل</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            لا توجد طلبات مسجلة
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== روابط Pagination في الأسفل ===== -->
        <div class="mt-4">
            {{ $requests->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection