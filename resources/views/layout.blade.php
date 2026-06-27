<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة المخزون')</title>
    <script src="https://cdn.tailwindcss.com"></script>
  
    <!-- تنسيقات مخصصة لتغيير الأزرار إلى اللون الأصفر -->
    <style>
        /* تغيير جميع الأزرار الزرقاء إلى أصفر */
        .bg-blue-500 {
            background-color: #eab308 !important; /* لون أصفر */
        }
        .bg-blue-500:hover {
            background-color: #ca8a04 !important; /* لون أصفر غامق عند المرور */
        }
        .bg-blue-600 {
            background-color: #ca8a04 !important;
        }
        .bg-blue-600:hover {
            background-color: #a16207 !important;
        }
        .hover\:bg-blue-600:hover {
            background-color: #ca8a04 !important;
        }
        .hover\:bg-blue-700:hover {
            background-color: #a16207 !important;
        }
        .focus\:border-blue-500:focus {
            border-color: #eab308 !important;
        }
        .focus\:ring-blue-500:focus {
            ring-color: #eab308 !important;
        }
        .text-blue-500 {
            color: #eab308 !important;
        }
        .text-blue-500:hover {
            color: #ca8a04 !important;
        }
        .text-blue-600 {
            color: #ca8a04 !important;
        }
        .text-blue-600:hover {
            color: #a16207 !important;
        }
        .border-blue-500 {
            border-color: #eab308 !important;
        }
        .ring-blue-500 {
            ring-color: #eab308 !important;
        }
        /* تغيير روابط التعديل */
        a.text-blue-600 {
            color: #ca8a04 !important;
        }
        a.text-blue-600:hover {
            color: #a16207 !important;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Navbar -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between h-16">
                   <div class="flex items-center">
    <img src="{{ asset('images/logo.png') }}" 
         alt="شعار النظام" 
         class="h-12 w-auto ml-3">
    <h1 class="text-xl font-bold text-gray-800">نظام إدارة المخزون</h1>
</div>
                    <div class="flex items-center space-x-4 space-x-reverse">
                        <span class="text-gray-600">
                            @auth
                                مرحباً، {{ Auth::user()->UserName }}
                                <span class="text-sm text-blue-600 mr-2">
                                    ({{ Auth::user()->Role == 'Manager' ? 'مدير' : (Auth::user()->Role == 'Storekeeper' ? 'أمين مخزن' : 'قسم') }})
                                </span>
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
                        <!-- لوحة التحكم (للجميع) -->
                        <li><a href="{{ route('dashboard') }}" class="block p-2 hover:bg-gray-100 rounded">📊 لوحة التحكم</a></li>

                        @auth
                            <!-- المواد: لأمين المخزن والمدير فقط -->
                            @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                                <li><a href="{{ route('items.index') }}" class="block p-2 hover:bg-gray-100 rounded">📦 المواد</a></li>
                            @endif

                            <!-- الحركات: لأمين المخزن والمدير فقط -->
                            @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                                <li><a href="{{ route('transactions.index') }}" class="block p-2 hover:bg-gray-100 rounded">🔄 الحركات</a></li>
                            @endif

                            <!-- الطلبات: للقسم والمدير فقط -->
                            @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Department')
                                <li><a href="{{ route('requests.index') }}" class="block p-2 hover:bg-gray-100 rounded">📝 الطلبات</a></li>
                            @endif

                            <!-- الموردين: لأمين المخزن والمدير فقط -->
                            @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                                <li><a href="{{ route('suppliers.index') }}" class="block p-2 hover:bg-gray-100 rounded">🏭 الموردين</a></li>
                            @endif

                            <!-- المخازن: لأمين المخزن والمدير فقط -->
                            @if(Auth::user()->Role == 'Manager' || Auth::user()->Role == 'Storekeeper')
                                <li><a href="{{ route('stores.index') }}" class="block p-2 hover:bg-gray-100 rounded">🏪 المخازن</a></li>
                            @endif

                            <!-- تسجيل الخروج (للجميع) -->
                            <li class="border-t pt-2 mt-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-right p-2 hover:bg-gray-100 rounded text-red-600">
                                        🚪 تسجيل خروج
                                    </button>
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
                     <!-- Footer -->
<footer class="bg-white shadow-lg mt-8 border-t">
    <div class="max-w-7xl mx-auto px-4 py-3">
        <div class="text-center text-gray-500 text-sm">
            © {{ date('Y') }} نظام إدارة المخزون - جميع الحقوق محفوظة
        </div>
    </div>
</footer>

                </div>
            </div>
        </div>
    </div>
</body>
</html>