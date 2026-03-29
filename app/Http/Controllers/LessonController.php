<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Video;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\ClinicalCase;
use App\Models\CaseDiscussion;
use App\Models\ThreeDModel;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Display the specified lesson.
     */
    public function show($slug)
    {
        $lesson = Lesson::with(['category', 'creator', 'quiz', 'videos', 'threeDModels'])
            ->where('slug', $slug)
            ->firstOrFail();

        // التحقق من صلاحية المشاهدة
        if (!$this->canViewLesson($lesson)) {
            return redirect()->route('pricing')
                ->with('error', 'يتطلب هذا الدرس اشتراكاً مميزاً.');
        }

        // زيادة عدد المشاهدات
        $lesson->increment('view_count');

        // الدروس المقترحة
        $relatedLessons = Lesson::where('category_id', $lesson->category_id)
            ->where('id', '!=', $lesson->id)
            ->where('is_published', true)
            ->where('required_level', $lesson->required_level)
            ->take(4)
            ->get();

        // قائمة التشغيل (دروس نفس الفئة)
        $playlist = Lesson::where('category_id', $lesson->category_id)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return view('lessons.show', compact('lesson', 'relatedLessons', 'playlist'));
    }

    /**
     * Check if user can view the lesson.
     */
    protected function canViewLesson(Lesson $lesson)
    {
        // إذا كان الدرس مجاني
        if ($lesson->is_free) {
            return true;
        }

        // إذا لم يكن المستخدم مسجلاً
        if (!Auth::check()) {
            return false;
        }

        $user = Auth::user();

        // إذا كان المستخدم مشرفاً أو مدرباً
        if (in_array($user->user_type, ['admin', 'super_admin', 'instructor'])) {
            return true;
        }

        // التحقق من الاشتراك
        if ($user->subscription_type !== 'free' && $user->subscription_end_date > now()) {
            return true;
        }

        return false;
    }

    /**
     * Mark lesson as completed.
     */
    public function markComplete(Request $request, Lesson $lesson)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً.']);
        }

        // حفظ التقدم في قاعدة البيانات (يتم تنفيذه لاحقاً)
        // auth()->user()->completedLessons()->syncWithoutDetaching([$lesson->id]);

        return response()->json(['success' => true]);
    }

    /**
     * Add lesson to favorites.
     */
    public function toggleFavorite(Request $request, Lesson $lesson)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'يجب تسجيل الدخول أولاً.']);
        }

        // تبديل حالة المفضلة (يتم تنفيذه لاحقاً)
        // $isFavorited = auth()->user()->favoriteLessons()->toggle([$lesson->id]);

        return response()->json([
            'success' => true,
            // 'favorited' => $isFavorited[$lesson->id] ?? false
        ]);
    }

    /**
     * Download lesson attachments.
     */
    public function downloadAttachment(Lesson $lesson, $attachmentIndex)
    {
        if (!Auth::check()) {
            abort(403);
        }

        if (!$this->canViewLesson($lesson)) {
            abort(403);
        }

        $attachments = $lesson->attachments ? json_decode($lesson->attachments, true) : [];
        
        if (!isset($attachments[$attachmentIndex])) {
            abort(404);
        }

        $filePath = $attachments[$attachmentIndex];
        
        if (!\Storage::disk('public')->exists($filePath)) {
            abort(404);
        }

        return \Storage::disk('public')->download($filePath);
    }

    /**
     * Display 3D model viewer.
     */
    public function view3DModel(Lesson $lesson)
    {
        if (!$lesson->3d_model_url) {
            abort(404);
        }

        if (!$this->canViewLesson($lesson)) {
            abort(403);
        }

        return view('lessons.3d-viewer', compact('lesson'));
    }

    /**
     * Submit lesson comment/discussion.
     */
    public function submitComment(Request $request, Lesson $lesson)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول لإضافة تعليق.');
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:2000',
            'parent_id' => 'nullable|exists:case_discussions,id',
        ]);

        // إنشاء التعليق (يمكن استخدام جدول منفصل لتعليقات الدروس)
        // $lesson->comments()->create([
        //     'user_id' => Auth::id(),
        //     'comment' => $validated['comment'],
        //     'parent_id' => $validated['parent_id'] ?? null,
        // ]);

        return redirect()->back()
            ->with('success', 'تم إضافة تعليقك بنجاح.');
    }

    /**
     * Start quiz for lesson.
     */
    public function startQuiz(Lesson $lesson)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'يجب تسجيل الدخول لبدء الاختبار.');
        }

        $quiz = $lesson->quiz;
        
        if (!$quiz || !$quiz->is_published) {
            abort(404);
        }

        // التحقق من عدد المحاولات المسموحة
        $attempts = QuizAttempt::where('user_id', Auth::id())
            ->where('quiz_id', $quiz->id)
            ->count();

        if ($quiz->max_attempts && $attempts >= $quiz->max_attempts) {
            return redirect()->back()
                ->with('error', 'لقد استنفذت عدد المحاولات المسموحة لهذا الاختبار.');
        }

        // إنشاء محاولة جديدة
        $attempt = QuizAttempt::create([
            'user_id' => Auth::id(),
            'quiz_id' => $quiz->id,
            'started_at' => now(),
            'answers' => json_encode([]),
        ]);

        return redirect()->route('quiz.take', $quiz->id)
            ->with('attempt_id', $attempt->id);
    }
}
