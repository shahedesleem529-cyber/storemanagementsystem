<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // معالجة تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'UserName' => 'required|string',
            'password' => 'required|string',
        ]);

        // محاولة تسجيل الدخول باستخدام UserName
        if (Auth::attempt(['UserName' => $request->UserName, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'مرحباً بك في النظام');
        }

        return back()->withErrors([
            'UserName' => 'اسم المستخدم أو كلمة المرور غير صحيحة',
        ])->onlyInput('UserName');
    }

    // عرض صفحة إنشاء حساب جديد
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // معالجة إنشاء حساب جديد
    public function register(Request $request)
    {
        $request->validate([
            'UserName' => 'required|string|max:100|unique:users,UserName',
            'password' => 'required|string|min:6|confirmed',
            'Role' => 'required|in:Storekeeper,Manager,Department',
        ]);

        $user = User::create([
            'UserName' => $request->UserName,
            'LoginInfo' => bcrypt($request->password),
            'Role' => $request->Role,
        ]);

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'تم إنشاء الحساب بنجاح');
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
}