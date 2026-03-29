<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'تشريح الأسنان',
                'slug' => 'dental-anatomy',
                'description' => 'دراسة تشريح الأسنان وتركيبها',
                'level' => 'beginner',
                'icon' => 'tooth.svg',
                'sort_order' => 1,
                'is_published' => true,
                'children' => [
                    ['name' => 'تشريح السن الواحد', 'slug' => 'single-tooth-anatomy', 'level' => 'beginner'],
                    ['name' => 'تشريح الفكين', 'slug' => 'jaw-anatomy', 'level' => 'intermediate'],
                ]
            ],
            [
                'name' => 'علاج الجذور',
                'slug' => 'root-canal-treatment',
                'description' => 'علاج قنوات الجذر والعصب',
                'level' => 'intermediate',
                'icon' => 'root-canal.svg',
                'sort_order' => 2,
                'is_published' => true,
                'children' => [
                    ['name' => 'تشخيص أمراض اللب', 'slug' => 'pulp-diseases-diagnosis', 'level' => 'intermediate'],
                    ['name' => 'تقنيات علاج الجذور', 'slug' => 'rct-techniques', 'level' => 'advanced'],
                ]
            ],
            [
                'name' => 'الحشوات التجميلية',
                'slug' => 'composite-restorations',
                'description' => 'الحشوات التجميلية والترميمية',
                'level' => 'intermediate',
                'icon' => 'composite.svg',
                'sort_order' => 3,
                'is_published' => true,
                'children' => [
                    ['name' => 'تحضير التجاويف', 'slug' => 'cavity-preparation', 'level' => 'intermediate'],
                    ['name' => 'تقنيات الحشو', 'slug' => 'filling-techniques', 'level' => 'advanced'],
                ]
            ],
            [
                'name' => 'جراحة الفم',
                'slug' => 'oral-surgery',
                'description' => 'جراحات الفم والأسنان',
                'level' => 'advanced',
                'icon' => 'surgery.svg',
                'sort_order' => 4,
                'is_published' => true,
                'children' => [
                    ['name' => 'قلع الأسنان', 'slug' => 'tooth-extraction', 'level' => 'intermediate'],
                    ['name' => 'جراحة الفكين', 'slug' => 'jaw-surgery', 'level' => 'advanced'],
                ]
            ],
            [
                'name' => 'طب أسنان الأطفال',
                'slug' => 'pediatric-dentistry',
                'description' => 'علاج أسنان الأطفال',
                'level' => 'intermediate',
                'icon' => 'pediatric.svg',
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'name' => 'تقويم الأسنان',
                'slug' => 'orthodontics',
                'description' => 'تقويم وعلاج سوء الإطباق',
                'level' => 'advanced',
                'icon' => 'orthodontics.svg',
                'sort_order' => 6,
                'is_published' => true,
            ],
            [
                'name' => 'أمراض اللثة',
                'slug' => 'periodontics',
                'description' => 'تشخيص وعلاج أمراض اللثة',
                'level' => 'intermediate',
                'icon' => 'periodontics.svg',
                'sort_order' => 7,
                'is_published' => true,
            ],
            [
                'name' => 'الأشعة السنية',
                'slug' => 'dental-radiology',
                'description' => 'الأشعة والتشخيص الشعاعي',
                'level' => 'beginner',
                'icon' => 'xray.svg',
                'sort_order' => 8,
                'is_published' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $parent = Category::create($categoryData);

            foreach ($children as $childData) {
                Category::create([
                    'name' => $childData['name'],
                    'slug' => $childData['slug'],
                    'description' => "فئة فرعية لـ {$parent->name}",
                    'parent_id' => $parent->id,
                    'level' => $childData['level'],
                    'icon' => $parent->icon,
                    'sort_order' => 1,
                    'is_published' => true,
                ]);
            }
        }

        $this->command->info('تم إنشاء الفئات التعليمية بنجاح');
    }
}
