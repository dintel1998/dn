<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'يرجى تسجيل الدخول أولاً');
        }

        $user = auth()->user();
        
        // التحقق من أن المستخدم لديه الصلاحية المطلوبة
        if (!$user->hasPermission($permission)) {
            abort(403, 'ليس لديك الصلاحية للقيام بهذا الإجراء');
        }

        return $next($request);
    }
}
