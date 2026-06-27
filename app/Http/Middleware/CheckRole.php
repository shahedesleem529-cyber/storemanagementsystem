<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->Role;

        // إذا كان المستخدم مدير، لديه كل الصلاحيات
        if ($userRole == 'Manager') {
            return $next($request);
        }

        // التحقق من الصلاحية
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // إذا لم يكن لديه صلاحية
        abort(403, 'ليس لديك صلاحية للوصول إلى هذه الصفحة');
    }
}