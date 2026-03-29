<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\QuizAttempt;
use App\Models\ClinicalCase;
use App\Models\SimulationProgress;
use App\Models\LiveSession;
use App\Models\SessionRegistration;
use App\Models\Order;
use App\Models\JobApplication;
use App\Models\Certificate;
use App\Models\Subscription;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display student dashboard overview.
     */
    public function index()
    {
        $user = Auth::user();

        // إحصائيات الطالب
        $stats = [
            'lessons_completed' => 0, // سيتم حسابها لاحقاً
            'quizzes_passed' => QuizAttempt::where('user_id', $user->id)
                ->where('passed', true)
                ->count(),
            'simulations_completed' => SimulationProgress::where('user_id', $user->id)
                ->where('is_completed', true)
                ->count(),
            'certificates_earned' => Certificate::where('user_id', $user->id)->count(),
        ];

        // الدروس الأخيرة المشاهدة
        $recentLessons = Lesson::whereHas('views', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->with(['category'])
            ->latest('views.created_at')
            ->take(5)
            ->get();

        // الدروس قيد التقدم
        $inProgressLessons = Lesson::where('is_published', true)
            ->take(5)
            ->get(); // سيتم تصفيتها حسب التقدم الفعلي

        // الاختبارات القادمة
        $upcomingQuizzes = []; // يمكن إضافتها لاحقاً

        // الجلسات المباشرة المسجل بها
        $registeredSessions = SessionRegistration::where('user_id', $user->id)
            ->with('session.instructor')
            ->where('attended', false)
            ->whereHas('session', function($q) {
                $q->where('session_date', '>', now());
            })
            ->orderBy('session.session_date')
            ->take(3)
            ->get();

        // آخر الشهادات
        $recentCertificates = Certificate::where('user_id', $user->id)
            ->latest()
            ->take(3)
            ->get();

        // تفاصيل الاشتراك
        $subscription = Subscription::where('name', $user->subscription_type)->first();
        $subscriptionStatus = [
            'type' => $user->subscription_type,
            'end_date' => $user->subscription_end_date,
            'is_active' => $user->subscription_end_date && $user->subscription_end_date > now(),
            'days_remaining' => $user->subscription_end_date 
                ? max(0, now()->diffInDays($user->subscription_end_date))
                : 0,
        ];

        return view('student.dashboard', compact(
            'stats',
            'recentLessons',
            'inProgressLessons',
            'registeredSessions',
            'recentCertificates',
            'subscriptionStatus'
        ));
    }

    /**
     * Display my lessons page.
     */
    public function myLessons(Request $request)
    {
        $user = Auth::user();

        $query = Lesson::with(['category', 'creator']);

        // تصفية حسب الحالة
        $filter = $request->input('filter', 'all');
        
        switch ($filter) {
            case 'completed':
                // سيتم إضافة علاقة completedLessons لاحقاً
                break;
            case 'favorites':
                // سيتم إضافة علاقة favoriteLessons لاحقاً
                break;
            case 'in_progress':
                // دروس تم مشاهدتها جزئياً
                break;
        }

        $lessons = $query->where('is_published', true)
            ->latest()
            ->paginate(12);

        return view('student.my-lessons', compact('lessons', 'filter'));
    }

    /**
     * Display my progress page.
     */
    public function myProgress()
    {
        $user = Auth::user();

        // تقدم عام (سيتم حسابه بناءً على الدروس المكتملة)
        $overallProgress = 0;

        // تقدم حسب الفئة
        $categoryProgress = [];

        // نتائج الاختبارات
        $quizResults = QuizAttempt::where('user_id', $user->id)
            ->with('quiz.lesson')
            ->latest()
            ->paginate(10);

        // نتائج المحاكاة
        $simulationResults = SimulationProgress::where('user_id', $user->id)
            ->with('simulation')
            ->latest()
            ->paginate(10);

        // نقاط القوة والضعف (تحليل بسيط)
        $strengths = [];
        $weaknesses = [];

        return view('student.my-progress', compact(
            'overallProgress',
            'categoryProgress',
            'quizResults',
            'simulationResults',
            'strengths',
            'weaknesses'
        ));
    }

    /**
     * Display my quizzes page.
     */
    public function myQuizzes()
    {
        $user = Auth::user();

        $attempts = QuizAttempt::where('user_id', $user->id)
            ->with('quiz.lesson')
            ->latest()
            ->paginate(15);

        return view('student.my-quizzes', compact('attempts'));
    }

    /**
     * Display my simulations page.
     */
    public function mySimulations()
    {
        $user = Auth::user();

        $progresses = SimulationProgress::where('user_id', $user->id)
            ->with('simulation')
            ->latest()
            ->paginate(12);

        return view('student.my-simulations', compact('progresses'));
    }

    /**
     * Display my cases page.
     */
    public function myCases()
    {
        $user = Auth::user();

        // الحالات التي شارك في مناقشتها
        $discussedCases = ClinicalCase::whereHas('discussions', function($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->withCount('discussions')
            ->latest()
            ->paginate(10);

        return view('student.my-cases', compact('discussedCases'));
    }

    /**
     * Display my live sessions page.
     */
    public function myLiveSessions()
    {
        $user = Auth::user();

        // الجلسات القادمة
        $upcomingSessions = SessionRegistration::where('user_id', $user->id)
            ->with('session.instructor')
            ->where('attended', false)
            ->whereHas('session', function($q) {
                $q->where('session_date', '>', now());
            })
            ->orderBy('session.session_date')
            ->paginate(10);

        // الجلسات السابقة
        $pastSessions = SessionRegistration::where('user_id', $user->id)
            ->with('session.instructor')
            ->whereHas('session', function($q) {
                $q->where('session_date', '<=', now());
            })
            ->orderBy('session.session_date', 'desc')
            ->paginate(10);

        return view('student.my-live-sessions', compact('upcomingSessions', 'pastSessions'));
    }

    /**
     * Display my subscription page.
     */
    public function mySubscription()
    {
        $user = Auth::user();

        $currentSubscription = Subscription::where('name', $user->subscription_type)->first();
        
        $paymentHistory = Payment::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $availableSubscriptions = Subscription::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('student.my-subscription', compact(
            'currentSubscription',
            'paymentHistory',
            'availableSubscriptions'
        ));
    }

    /**
     * Display my orders page.
     */
    public function myOrders()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('student.my-orders', compact('orders'));
    }

    /**
     * Display my job applications page.
     */
    public function myApplications()
    {
        $user = Auth::user();

        $applications = JobApplication::where('user_id', $user->id)
            ->with('job.company')
            ->latest()
            ->paginate(10);

        return view('student.my-applications', compact('applications'));
    }

    /**
     * Display certificates page.
     */
    public function myCertificates()
    {
        $user = Auth::user();

        $certificates = Certificate::where('user_id', $user->id)
            ->with(['lesson', 'course'])
            ->latest()
            ->paginate(12);

        return view('student.my-certificates', compact('certificates'));
    }

    /**
     * Download certificate.
     */
    public function downloadCertificate(Certificate $certificate)
    {
        if ($certificate->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$certificate->certificate_file) {
            abort(404);
        }

        return \Storage::disk('public')->download($certificate->certificate_file);
    }
}
