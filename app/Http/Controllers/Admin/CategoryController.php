<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index()
    {
        $categories = Category::withCount('lessons')
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->get();
        $levels = ['beginner', 'intermediate', 'advanced'];
        
        return view('admin.categories.create', compact('parentCategories', 'levels'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ]);

        // إنشاء slug إذا لم يتم تقديمه
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        // التحقق من تفرد slug
        if (Category::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'parent_id' => $validated['parent_id'] ?? null,
            'level' => $validated['level'],
            'icon' => $validated['icon'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إضافة الفئة بنجاح.');
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        $category->load(['parent', 'children', 'lessons']);
        
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        $levels = ['beginner', 'intermediate', 'advanced'];
        
        return view('admin.categories.edit', compact('category', 'parentCategories', 'levels'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', \Illuminate\Validation\Rule::unique('categories')->ignore($category->id)],
            'description' => 'nullable|string',
            'parent_id' => ['nullable', 'exists:categories,id', \Illuminate\Validation\Rule::notIn([$category->id])],
            'level' => 'required|in:beginner,intermediate,advanced',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ]);

        // إنشاء slug إذا لم يتم تقديمه
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تحديث الفئة بنجاح.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // التحقق من وجود دروس في هذه الفئة
        if ($category->lessons()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف الفئة لوجود دروس تابعة لها.');
        }

        // التحقق من وجود فئات فرعية
        if ($category->children()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف الفئة لوجود فئات فرعية تابعة لها.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف الفئة بنجاح.');
    }

    /**
     * Update sort order of categories.
     */
    public function updateSortOrder(Request $request)
    {
        $validated = $request->validate([
            'categories' => 'required|array',
        ]);

        foreach ($validated['categories'] as $index => $categoryId) {
            Category::where('id', $categoryId)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
