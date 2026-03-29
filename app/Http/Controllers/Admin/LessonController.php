<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Category;
use App\Models\Video;
use App\Models\Quiz;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /**
     * Display a listing of lessons.
     */
    public function index(Request $request)
    {
        $query = Lesson::with(['category', 'creator']);

        // تصفية حسب الفئة
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // تصفية حسب حالة النشر
        if ($request->has('is_published')) {
            $query->where('is_published', $request->is_published);
        }

        // تصفية حسب المستوى
        if ($request->filled('required_level')) {
            $query->where('required_level', $request->required_level);
        }

        // بحث بالعنوان
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        // تصفية حسب المجاني/المدفوع
        if ($request->has('is_free')) {
            $query->where('is_free', $request->is_free);
        }

        $lessons = $query->latest()->paginate(20);
        $categories = Category::all();

        return view('admin.lessons.index', compact('lessons', 'categories'));
    }

    /**
     * Show the form for creating a new lesson.
     */
    public function create()
    {
        $categories = Category::where('is_published', true)->get();
        $levels = ['beginner', 'intermediate', 'advanced'];
        $videoTypes = ['uploaded', 'youtube', 'vimeo'];
        
        return view('admin.lessons.create', compact('categories', 'levels', 'videoTypes'));
    }

    /**
     * Store a newly created lesson in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:lessons',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:500',
            'video_type' => 'nullable|in:uploaded,youtube,vimeo',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:1048576', // 1GB max
            'duration' => 'nullable|integer|min:1',
            'thumbnail' => 'nullable|image|max:2048',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240', // 10MB per file
            '3d_model_url' => 'nullable|url|max:500',
            'is_free' => 'boolean',
            'required_level' => 'required|in:beginner,intermediate,advanced',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ]);

        // إنشاء slug إذا لم يتم تقديمه
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // التحقق من تفرد slug
        if (Lesson::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }

        // رفع ملف الفيديو إذا وجد
        if ($request->hasFile('video_file')) {
            $validated['video_file'] = $request->file('video_file')
                ->store('videos/lessons', 'public');
        }

        // رفع الصورة المصغرة إذا وجدت
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('thumbnails/lessons', 'public');
        }

        // رفع المرفقات إذا وجدت
        $attachmentsPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $attachment) {
                $attachmentsPaths[] = $attachment->store('attachments/lessons', 'public');
            }
            $validated['attachments'] = json_encode($attachmentsPaths);
        }

        Lesson::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'category_id' => $validated['category_id'],
            'content' => $validated['content'],
            'video_url' => $validated['video_url'] ?? null,
            'video_type' => $validated['video_type'] ?? 'uploaded',
            'video_file' => $validated['video_file'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'thumbnail' => $validated['thumbnail'] ?? null,
            'attachments' => $validated['attachments'] ?? null,
            '3d_model_url' => $validated['3d_model_url'] ?? null,
            'is_free' => $request->has('is_free'),
            'required_level' => $validated['required_level'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->has('is_published'),
            'published_at' => $request->has('is_published') ? now() : null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم إضافة الدرس بنجاح.');
    }

    /**
     * Display the specified lesson.
     */
    public function show(Lesson $lesson)
    {
        $lesson->load(['category', 'creator', 'quiz', 'videos', 'threeDModels']);
        
        return view('admin.lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified lesson.
     */
    public function edit(Lesson $lesson)
    {
        $categories = Category::where('is_published', true)->get();
        $levels = ['beginner', 'intermediate', 'advanced'];
        $videoTypes = ['uploaded', 'youtube', 'vimeo'];
        
        // فك تشفير المرفقات
        $attachments = $lesson->attachments ? json_decode($lesson->attachments, true) : [];
        
        return view('admin.lessons.edit', compact('lesson', 'categories', 'levels', 'videoTypes', 'attachments'));
    }

    /**
     * Update the specified lesson in storage.
     */
    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', \Illuminate\Validation\Rule::unique('lessons')->ignore($lesson->id)],
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string',
            'video_url' => 'nullable|url|max:500',
            'video_type' => 'nullable|in:uploaded,youtube,vimeo',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,wmv|max:1048576',
            'duration' => 'nullable|integer|min:1',
            'thumbnail' => 'nullable|image|max:2048',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240',
            '3d_model_url' => 'nullable|url|max:500',
            'is_free' => 'boolean',
            'required_level' => 'required|in:beginner,intermediate,advanced',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ]);

        // إنشاء slug إذا لم يتم تقديمه
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // رفع ملف الفيديو إذا وجد
        if ($request->hasFile('video_file')) {
            // حذف الفيديو القديم إذا وجد
            if ($lesson->video_file) {
                Storage::disk('public')->delete($lesson->video_file);
            }
            
            $validated['video_file'] = $request->file('video_file')
                ->store('videos/lessons', 'public');
        }

        // رفع الصورة المصغرة إذا وجدت
        if ($request->hasFile('thumbnail')) {
            // حذف الصورة القديمة إذا وجدت
            if ($lesson->thumbnail) {
                Storage::disk('public')->delete($lesson->thumbnail);
            }
            
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('thumbnails/lessons', 'public');
        }

        // رفع المرفقات الجديدة
        if ($request->hasFile('attachments')) {
            $existingAttachments = $lesson->attachments ? json_decode($lesson->attachments, true) : [];
            
            foreach ($request->file('attachments') as $attachment) {
                $existingAttachments[] = $attachment->store('attachments/lessons', 'public');
            }
            
            $validated['attachments'] = json_encode($existingAttachments);
        }

        $lesson->update($validated);

        // تحديث published_at عند النشر
        if ($request->has('is_published') && !$lesson->published_at) {
            $lesson->update(['published_at' => now()]);
        } elseif (!$request->has('is_published')) {
            $lesson->update(['published_at' => null]);
        }

        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم تحديث الدرس بنجاح.');
    }

    /**
     * Remove the specified lesson from storage.
     */
    public function destroy(Lesson $lesson)
    {
        // حذف ملف الفيديو إذا وجد
        if ($lesson->video_file) {
            Storage::disk('public')->delete($lesson->video_file);
        }

        // حذف الصورة المصغرة إذا وجدت
        if ($lesson->thumbnail) {
            Storage::disk('public')->delete($lesson->thumbnail);
        }

        // حذف المرفقات إذا وجدت
        if ($lesson->attachments) {
            $attachments = json_decode($lesson->attachments, true);
            foreach ($attachments as $attachment) {
                Storage::disk('public')->delete($attachment);
            }
        }

        $lesson->delete();

        return redirect()->route('admin.lessons.index')
            ->with('success', 'تم حذف الدرس بنجاح.');
    }

    /**
     * Toggle lesson published status.
     */
    public function togglePublished(Lesson $lesson)
    {
        $lesson->update([
            'is_published' => !$lesson->is_published,
            'published_at' => !$lesson->is_published ? now() : null,
        ]);

        return redirect()->back()
            ->with('success', 'تم تغيير حالة النشر بنجاح.');
    }

    /**
     * Preview lesson before publishing.
     */
    public function preview(Lesson $lesson)
    {
        return view('admin.lessons.preview', compact('lesson'));
    }
}
