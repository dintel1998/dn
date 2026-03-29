<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Lesson;
use App\Models\Video;
use App\Models\ClinicalCase;
use App\Models\Quiz;
use App\Models\Subscription;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Job;
use App\Models\Advertisement;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard overview
     */
    public function index()
    {
        // إحصائيات عامة
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::where('user_type', 'student')->count(),
            'total_instructors' => User::where('user_type', 'instructor')->count(),
            'total_lessons' => Lesson::count(),
            'total_videos' => Video::count(),
            'total_cases' => ClinicalCase::count(),
            'total_quizzes' => Quiz::count(),
            'monthly_revenue' => Payment::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'active_subscriptions' => Subscription::whereHas('payments', function($q) {
                $q->where('status', 'completed');
            })->count(),
        ];

        // آخر الأنشطة
        $recentUsers = User::latest()->take(5)->get();
        $recentLessons = Lesson::with('category')->latest()->take(5)->get();
        $recentPayments = Payment::with('user')->latest()->take(5)->get();

        // الدروس الأكثر مشاهدة
        $popularLessons = Lesson::orderBy('view_count', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentLessons', 'recentPayments', 'popularLessons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
