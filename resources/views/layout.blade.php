<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة المخزون')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navbar -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-bold text-gray-800">نظام إدارة المخزون</h1>
                    </div>
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <span class="text-gray-600">
                            @auth
                                مرحباً، {{ Auth::user()->UserName }}
                            @else
                                مرحباً، زائر
                            @endauth
                        </span>
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-lg min-h-screen">
                <div class="p-4">
                    <ul class="space-y-2">
                        <li><a href="{{ route('dashboard') }}" class="block p-2 hover:bg-gray-100 rounded">📊 لوحة التحكم</a></li>
                        <li><a href="{{ route('items.index') }}" class="block p-2 hover:bg-gray-100 rounded">📦 المواد</a></li>
                        <li><a href="{{ route('transactions.index') }}" class="block p-2 hover:bg-gray-100 rounded">🔄 الحركات</a></li>
                        <li><a href="{{ route('requests.index') }}" class="block p-2 hover:bg-gray-100 rounded">📝 الطلبات</a></li>
                        <li><a href="{{ route('suppliers.index') }}" class="block p-2 hover:bg-gray-100 rounded">🏭 الموردين</a></li>
                        <li><a href="{{ route('stores.index') }}" class="block p-2 hover:bg-gray-100 rounded">🏪 المخازن</a></li>
                        @auth
                        <li class="border-t pt-2 mt-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-right p-2 hover:bg-gray-100 rounded">🚪 تسجيل خروج</button>
                            </form>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                <div class="py-6">
                    <div class="max-w-7xl mx-auto px-4">
                        <!-- عرض رسائل النجاح والخطأ -->
                        @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- المحتوى الرئيسي -->
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>