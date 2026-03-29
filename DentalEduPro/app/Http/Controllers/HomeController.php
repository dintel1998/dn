<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Video;
use App\Models\User;
use App\Models\ClinicalCase;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        // Get latest published lessons
        $latestLessons = Lesson::with('category')
            ->published()
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        // Get featured videos
        $featuredVideos = Video::published()
            ->featured()
            ->orderBy('view_count', 'desc')
            ->limit(4)
            ->get();

        // Get statistics
        $stats = [
            'students' => User::where('user_type', User::TYPE_STUDENT)->count(),
            'lessons' => Lesson::published()->count(),
            'videos' => Video::published()->count(),
            'instructors' => User::where('user_type', User::TYPE_INSTRUCTOR)->count(),
        ];

        return view('home.index', compact('latestLessons', 'featuredVideos', 'stats'));
    }

    /**
     * Display about page
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Display pricing page
     */
    public function pricing()
    {
        return view('pages.pricing');
    }

    /**
     * Display FAQ page
     */
    public function faq()
    {
        return view('pages.faq');
    }
}
