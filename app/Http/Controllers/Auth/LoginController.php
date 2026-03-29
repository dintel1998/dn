<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'boolean',
        ]);

        $remember = $request->filled('remember');

        // محاولة تسجيل الدخول
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // التحقق من حالة المستخدم
            if (!Auth::user()->is_active) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'email' => 'حسابك غير مفعل. يرجى التواصل مع الإدارة.',
                ]);
            }

            // تحديث آخر تسجيل دخول
            Auth::user()->update(['last_login' => now()]);

            // إعادة التوجيه حسب نوع المستخدم
            return $this->authenticated($request, Auth::user());
        }

        throw ValidationException::withMessages([
            'email' => 'بيانات الاعتماد المقدمة غير صحيحة.',
        ]);
    }

    /**
     * The user has been authenticated.
     */
    protected function authenticated(Request $request, $user)
    {
        switch ($user->user_type) {
            case 'admin':
            case 'super_admin':
                return redirect()->intended(route('admin.dashboard'));
            
            case 'instructor':
                return redirect()->intended(route('instructor.dashboard'));
            
            case 'student':
                return redirect()->intended(route('student.dashboard'));
            
            default:
                return redirect()->intended(route('home'));
        }
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'تم تسجيل الخروج بنجاح.');
    }
}
