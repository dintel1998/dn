<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'full_name' => 'required|string|max:255',
            'user_type' => 'required|in:student,instructor',
            'phone' => 'nullable|string|max:20',
            'university' => 'nullable|string|max:255',
            'academic_year' => 'nullable|integer|min:1|max:7',
            'specialization' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'terms' => 'accepted',
        ]);

        // إنشاء المستخدم
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'full_name' => $validated['full_name'],
            'user_type' => $validated['user_type'],
            'phone' => $validated['phone'] ?? null,
            'university' => $validated['university'] ?? null,
            'academic_year' => $validated['academic_year'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'subscription_type' => 'free',
            'is_active' => true,
        ]);

        // تسجيل الدخول تلقائياً
        Auth::login($user);

        // إرسال بريد التحقق من البريد الإلكتروني (اختياري)
        // $user->sendEmailVerificationNotification();

        return redirect()->intended(route('home'))
            ->with('success', 'تم التسجيل بنجاح! مرحباً بك في DentalEduPro.');
    }
}
