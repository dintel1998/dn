<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // تصفية حسب نوع المستخدم
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // بحث بالاسم أو البريد الإلكتروني
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        // تصفية حسب الحالة
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // تصفية حسب نوع الاشتراك
        if ($request->filled('subscription_type')) {
            $query->where('subscription_type', $request->subscription_type);
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $userTypes = ['student', 'instructor', 'admin', 'super_admin'];
        $subscriptionTypes = ['free', 'basic', 'pro', 'institutional'];
        
        return view('admin.users.create', compact('userTypes', 'subscriptionTypes'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'user_type' => 'required|in:student,instructor,admin,super_admin',
            'profile_image' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'academic_year' => 'nullable|integer|min:1|max:7',
            'university' => 'nullable|string|max:255',
            'subscription_type' => 'required|in:free,basic,pro,institutional',
            'is_active' => 'boolean',
        ]);

        // رفع الصورة الشخصية
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('avatars', 'public');
        }

        // إنشاء المستخدم
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'user_type' => $validated['user_type'],
            'profile_image' => $validated['profile_image'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'academic_year' => $validated['academic_year'] ?? null,
            'university' => $validated['university'] ?? null,
            'subscription_type' => $validated['subscription_type'],
            'is_active' => $request->has('is_active'),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load(['lessons', 'quizAttempts', 'payments', 'orders']);
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $userTypes = ['student', 'instructor', 'admin', 'super_admin'];
        $subscriptionTypes = ['free', 'basic', 'pro', 'institutional'];
        
        return view('admin.users.edit', compact('user', 'userTypes', 'subscriptionTypes'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'full_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'user_type' => 'required|in:student,instructor,admin,super_admin',
            'profile_image' => 'nullable|image|max:2048',
            'bio' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'academic_year' => 'nullable|integer|min:1|max:7',
            'university' => 'nullable|string|max:255',
            'subscription_type' => 'required|in:free,basic,pro,institutional',
            'is_active' => 'boolean',
        ]);

        // رفع الصورة الشخصية
        if ($request->hasFile('profile_image')) {
            // حذف الصورة القديمة إذا وجدت
            if ($user->profile_image) {
                \Storage::disk('public')->delete($user->profile_image);
            }
            
            $validated['profile_image'] = $request->file('profile_image')
                ->store('avatars', 'public');
        }

        // تحديث كلمة المرور إذا تم تقديمها
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // لا يمكن حذف المشرف العام
        if ($user->user_type === 'super_admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'لا يمكن حذف المشرف العام.');
        }

        // حذف الصورة الشخصية إذا وجدت
        if ($user->profile_image) {
            \Storage::disk('public')->delete($user->profile_image);
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'تم حذف المستخدم بنجاح.');
    }

    /**
     * Toggle user active status.
     */
    public function toggleActive(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return redirect()->back()
            ->with('success', 'تم تغيير حالة المستخدم بنجاح.');
    }

    /**
     * Send notification to user.
     */
    public function sendNotification(Request $request, User $user)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'link' => 'nullable|url',
        ]);

        $user->notifications()->create([
            'type' => 'admin_message',
            'title' => $validated['title'],
            'message' => $validated['message'],
            'link' => $validated['link'] ?? null,
            'is_read' => false,
        ]);

        // إرسال بريد إلكتروني أيضاً (اختياري)
        // Mail::to($user->email)->send(new AdminNotification($validated));

        return redirect()->back()
            ->with('success', 'تم إرسال الإشعار بنجاح.');
    }
}
