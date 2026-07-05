<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - نظام إدارة المخزون</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; background: #f4f6f9; }
        .login-card { max-width: 400px; margin: 100px auto; }
        .logo-img { width: 80px; height: 80px; object-fit: contain; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card card shadow-lg">
            <div class="card-body p-5">
                <!-- ===== شعار البلدية ===== -->
                <div class="text-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" 
                         alt="شعار البلدية" 
                         class="logo-img">
                </div>
                <h3 class="text-center mb-1">نظام إدارة المخزون</h3>
                <p class="text-center text-muted small mb-4">بلدية _______</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">اسم المستخدم</label>
                        <input type="text" name="UserName" value="{{ old('UserName') }}" 
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول
                    </button>
                </form>

                <div class="mt-3 text-center">
                    <p>ليس لديك حساب؟ <a href="{{ route('register') }}">إنشاء حساب جديد</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>