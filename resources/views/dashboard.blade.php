@extends('layout')

@section('title', 'لوحة التحكم')

@section('content')
<div class="space-y-6">
    <!-- عنوان الصفحة -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800">📊 لوحة التحكم</h2>
        <p class="text-gray-600">مرحباً بك في نظام إدارة المخزون</p>
    </div>

    <!-- بطاقات الإحصائيات الأساسية -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100">إجمالي المواد</p>
                    <p class="text-3xl font-bold">{{ $totalItems }}</p>
                </div>
                <div class="text-4xl">📦</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100">إجمالي الكمية</p>
                    <p class="text-3xl font-bold">{{ number_format($totalQuantity) }}</p>
                </div>
                <div class="text-4xl">📊</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100">مواد منخفضة</p>
                    <p class="text-3xl font-bold {{ $lowStockItems > 0 ? 'text-red-300' : '' }}">{{ $lowStockItems }}</p>
                </div>
                <div class="text-4xl">⚠️</div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg shadow p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100">مواد منتهية</p>
                    <p class="text-3xl font-bold">{{ $expiredItems }}</p>
                </div>
                <div class="text-4xl">⏰</div>
            </div>
        </div>
    </div>

    <!-- ===== زر التقارير (للمدير فقط) ===== -->
    @auth
        @if(Auth::user()->Role == 'Manager')
            <div class="flex justify-center mt-4">
                <a href="{{ route('reports.index') }}" 
                   class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300 hover:scale-105 flex items-center gap-2">
                    <span class="text-xl">📊</span>
                    الذهاب إلى التقارير
                    <span class="text-xl">→</span>
                </a>
            </div>
        @endif
    @endauth

    <!-- صف ثاني من البطاقات -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500">الحركات الكلية</p>
                    <p class="text-2xl font-bold">{{ $totalTransactions }}</p>
                </div>
                <div class="text-3xl">🔄</div>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-green-600">دخول: {{ $totalIn }}</span>
                <span class="text-red-600">خروج: {{ $totalOut }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500">طلبات معلقة</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $pendingRequests }}</p>
                </div>
                <div class="text-3xl">⏳</div>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-green-600">موافقة: {{ $approvedRequests }}</span>
                <span class="text-red-600">مرفوض: {{ $rejectedRequests }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500">الموردين</p>
                    <p class="text-2xl font-bold">{{ $totalSuppliers }}</p>
                </div>
                <div class="text-3xl">🏭</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-gray-500">المخازن</p>
                    <p class="text-2xl font-bold">{{ $totalStores }}</p>
                </div>
                <div class="text-3xl">🏪</div>
            </div>
        </div>
    </div>

    <!-- الرسوم البيانية والمخططات -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- المواد حسب المخازن -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">المواد حسب المخازن</h3>
            <div class="space-y-3">
                @foreach($itemsByStore as $store)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>{{ $store->StoreName }}</span>
                            <span>{{ $store->items_count }} مادة</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                                $maxItems = $itemsByStore->max('items_count') ?: 1;
                                $percentage = ($store->items_count / $maxItems) * 100;
                            @endphp
                            <div class="bg-blue-500 rounded-full h-2" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- الحركات اليومية -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">آخر 7 أيام - الحركات اليومية</h3>
            <div class="space-y-3">
                @foreach($dailyTransactions as $day)
                    <div>
                        <div class="flex justify-between mb-1">
                            <span>{{ $day->date }}</span>
                            <div class="space-x-4">
                                <span class="text-green-600">دخول: {{ $day->total_in }}</span>
                                <span class="text-red-600">خروج: {{ $day->total_out }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2 space-x-reverse">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                @php
                                    $maxDaily = max($day->total_in, $day->total_out) ?: 1;
                                    $inPercent = ($day->total_in / $maxDaily) * 100;
                                @endphp
                                <div class="bg-green-500 rounded-full h-2" style="width: {{ $inPercent }}%"></div>
                            </div>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                @php
                                    $outPercent = ($day->total_out / $maxDaily) * 100;
                                @endphp
                                <div class="bg-red-500 rounded-full h-2" style="width: {{ $outPercent }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- الجداول الأخيرة -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- أحدث المواد -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-bold">أحدث المواد</h3>
            </div>
            <div class="p-4">
                <table class="w-full">
                    <thead>
                        <tr class="text-right">
                            <th class="pb-2">الاسم</th>
                            <th class="pb-2">الكمية</th>
                            <th class="pb-2">المخزن</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentItems as $item)
                        <tr class="border-t">
                            <td class="py-2">{{ $item->ItemName }}</td>
                            <td class="py-2">
                                <span class="px-2 py-1 rounded text-white {{ $item->Quantity < 10 ? 'bg-red-500' : 'bg-green-500' }}">
                                    {{ $item->Quantity }}
                                </span>
                            </td>
                            <td class="py-2">{{ $item->store->StoreName ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('items.index') }}" class="text-blue-500 hover:underline text-sm mt-3 inline-block">عرض الكل →</a>
            </div>
        </div>

        <!-- أحدث الطلبات -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4 border-b">
                <h3 class="text-lg font-bold">أحدث الطلبات</h3>
            </div>
            <div class="p-4">
                <table class="w-full">
                    <thead>
                        <tr class="text-right">
                            <th class="pb-2">القسم</th>
                            <th class="pb-2">المادة</th>
                            <th class="pb-2">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentRequests as $request)
                        <tr class="border-t">
                            <td class="py-2">{{ $request->DepartmentName }}</td>
                            <td class="py-2">{{ $request->item->ItemName ?? '-' }}</td>
                            <td class="py-2">
                                @if($request->Status == 'Pending')
                                    <span class="px-2 py-1 rounded text-white bg-yellow-500 text-xs">معلق</span>
                                @elseif($request->Status == 'Approved')
                                    <span class="px-2 py-1 rounded text-white bg-green-500 text-xs">موافق</span>
                                @else
                                    <span class="px-2 py-1 rounded text-white bg-red-500 text-xs">مرفوض</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('requests.index') }}" class="text-blue-500 hover:underline text-sm mt-3 inline-block">عرض الكل →</a>
            </div>
        </div>
    </div>
</div>
@endsection