<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - نظام إدارة المخزون</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
           <div class="text-center mb-8">
                <!-- صورة بدلاً من الأيقونة -->
                <img src="{{ asset('images/logo.png') }}" 
                     alt="شعار النظام" 
                     class="h-20 w-auto mx-auto mb-4">
                <h1 class="text-2xl font-bold text-gray-800">نظام إدارة المخزون</h1>
                <p class="text-gray-600">تسجيل الدخول</p>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">اسم المستخدم <span class="text-red-500">*</span></label>
                    <input type="text" 
                           name="UserName" 
                           value="{{ old('UserName') }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">كلمة المرور <span class="text-red-500">*</span></label>
                    <input type="password" 
                           name="password" 
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                    <p class="text-gray-500 text-sm mt-1">كلمة المرور يجب أن تكون 6 أحرف على الأقل</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">تأكيد كلمة المرور <span class="text-red-500">*</span></label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">الدور الوظيفي <span class="text-red-500">*</span></label>
                    <select name="Role" 
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:border-blue-500"
                            required>
                        <option value="">اختر الدور</option>
                        <option value="Storekeeper">أمين مخزن</option>
                        <option value="Manager">مدير</option>
                        <option value="Department">قسم</option>
                    </select>
                </div>

<button type="submit" 
        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 rounded-lg transition">
    تسجيل الدخول
</button>
            </form>

            <div class="mt-4 text-center">
                <p class="text-gray-600">لديك حساب بالفعل؟ 
                    <a href="{{ route('login') }}" class="text-blue-500 hover:underline">تسجيل الدخول</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>