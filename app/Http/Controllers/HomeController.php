<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Video;
use App\Models\Category;
use App\Models\ClinicalCase;
use App\Models\User;
use App\Models\Subscription;
use App\Models\LiveSession;
use App\Models\Job;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index()
    {
        // إحصائيات عامة
        $stats = [
            'students' => User::where('user_type', 'student')->count(),
            'lessons' => Lesson::where('is_published', true)->count(),
            'videos' => Video::where('is_published', true)->count(),
            'instructors' => User::where('user_type', 'instructor')->count(),
        ];

        // أحدث الدروس
        $latestLessons = Lesson::with(['category', 'creator'])
            ->where('is_published', true)
            ->latest('published_at')
            ->take(6)
            ->get();

        // أحدث الفيديوهات المميزة
        $featuredVideos = Video::where('is_published', true)
            ->where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        // باقات الاشتراك
        $subscriptions = Subscription::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        // أحدث الحالات السريرية
        $latestCases = ClinicalCase::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        // المدربين المميزين
        $featuredInstructors = User::where('user_type', 'instructor')
            ->has('lessons')
            ->latest()
            ->take(4)
            ->get();

        // الجلسات المباشرة القادمة
        $upcomingSessions = LiveSession::where('is_published', true)
            ->where('session_date', '>', now())
            ->orderBy('session_date')
            ->take(3)
            ->get();

        // الوظائف المميزة
        $featuredJobs = Job::where('status', 'approved')
            ->where('is_featured', true)
            ->where('application_deadline', '>=', now())
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact(
            'stats',
            'latestLessons',
            'featuredVideos',
            'subscriptions',
            'latestCases',
            'featuredInstructors',
            'upcomingSessions',
            'featuredJobs'
        ));
    }

    /**
     * Display the library page with filtering.
     */
    public function library(Request $request)
    {
        $query = Lesson::with(['category', 'creator'])
            ->where('is_published', true);

        // تصفية حسب الفئة
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // تصفية حسب المستوى
        if ($request->filled('level')) {
            $query->where('required_level', $request->level);
        }

        // تصفية حسب نوع المحتوى
        if ($request->filled('content_type')) {
            switch ($request->content_type) {
                case 'video':
                    $query->whereNotNull('video_url');
                    break;
                case 'text':
                    $query->whereNull('video_url');
                    break;
                case '3d_model':
                    $query->whereNotNull('3d_model_url');
                    break;
            }
        }

        // تصفية حسب المجاني/المدفوع
        if ($request->has('is_free')) {
            $query->where('is_free', $request->boolean('is_free'));
        }

        // بحث بالكلمات المفتاحية
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // ترتيب النتائج
        switch ($request->input('sort', 'latest')) {
            case 'latest':
                $query->latest('published_at');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            case 'duration':
                $query->orderBy('duration', 'asc');
                break;
        }

        $lessons = $query->paginate(12);
        
        // الفئات للتصفية الجانبية
        $categories = Category::where('is_published', true)
            ->withCount('lessons')
            ->get();

        $levels = ['beginner' => 'مبتدئ', 'intermediate' => 'متوسط', 'advanced' => 'متقدم'];

        return view('library', compact('lessons', 'categories', 'levels'));
    }

    /**
     * Display pricing page.
     */
    public function pricing()
    {
        $subscriptions = Subscription::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('pricing', compact('subscriptions'));
    }

    /**
     * Display instructors page.
     */
    public function instructors()
    {
        $instructors = User::where('user_type', 'instructor')
            ->withCount(['lessons', 'videos'])
            ->latest()
            ->paginate(12);

        return view('instructors', compact('instructors'));
    }

    /**
     * Display instructor profile.
     */
    public function instructorProfile(User $instructor)
    {
        if ($instructor->user_type !== 'instructor') {
            abort(404);
        }

        $instructor->load(['lessons', 'videos', 'liveSessions']);
        
        $lessons = $instructor->lessons()->where('is_published', true)->latest()->take(6)->get();
        $videos = $instructor->videos()->where('is_published', true)->latest()->take(6)->get();
        $upcomingSessions = $instructor->liveSessions()
            ->where('session_date', '>', now())
            ->orderBy('session_date')
            ->take(3)
            ->get();

        return view('instructor-profile', compact('instructor', 'lessons', 'videos', 'upcomingSessions'));
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     */
    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // إرسال البريد الإلكتروني للإدارة (يتم تنفيذه لاحقاً)
        // Mail::to('admin@dentaledupro.com')->send(new ContactMessage($validated));

        return redirect()->back()
            ->with('success', 'تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');
    }

    /**
     * Display FAQ page.
     */
    public function faq()
    {
        return view('faq');
    }

    /**
     * Search across the site.
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (empty($query)) {
            return redirect()->back();
        }

        // بحث في الدروس
        $lessons = Lesson::where('is_published', true)
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->take(5)
            ->get();

        // بحث في الفيديوهات
        $videos = Video::where('is_published', true)
            ->where('title', 'like', "%{$query}%")
            ->take(5)
            ->get();

        // بحث في الحالات السريرية
        $cases = ClinicalCase::where('is_published', true)
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->take(5)
            ->get();

        // بحث في المستخدمين (للمدربين)
        $instructors = User::where('user_type', 'instructor')
            ->where('full_name', 'like', "%{$query}%")
            ->take(5)
            ->get();

        return view('search', compact('lessons', 'videos', 'cases', 'instructors', 'query'));
    }
}
