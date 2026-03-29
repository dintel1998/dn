<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الصلاحيات
        $permissions = [
            // صلاحيات المحتوى
            ['name' => 'view_lessons', 'description' => 'عرض الدروس'],
            ['name' => 'create_lessons', 'description' => 'إنشاء دروس جديدة'],
            ['name' => 'edit_lessons', 'description' => 'تعديل الدروس'],
            ['name' => 'delete_lessons', 'description' => 'حذف الدروس'],
            ['name' => 'publish_lessons', 'description' => 'نشر الدروس'],
            
            // صلاحيات الفيديوهات
            ['name' => 'view_videos', 'description' => 'عرض الفيديوهات'],
            ['name' => 'upload_videos', 'description' => 'رفع فيديوهات'],
            ['name' => 'delete_videos', 'description' => 'حذف فيديوهات'],
            
            // صلاحيات الاختبارات
            ['name' => 'create_quizzes', 'description' => 'إنشاء اختبارات'],
            ['name' => 'edit_quizzes', 'description' => 'تعديل اختبارات'],
            ['name' => 'view_quiz_results', 'description' => 'عرض نتائج الاختبارات'],
            
            // صلاحيات الحالات السريرية
            ['name' => 'create_cases', 'description' => 'إضافة حالات سريرية'],
            ['name' => 'edit_cases', 'description' => 'تعديل حالات سريرية'],
            ['name' => 'approve_cases', 'description' => 'الموافقة على حالات سريرية'],
            
            // صلاحيات المستخدمين
            ['name' => 'manage_users', 'description' => 'إدارة المستخدمين'],
            ['name' => 'manage_roles', 'description' => 'إدارة الأدوار والصلاحيات'],
            
            // صلاحيات الاشتراكات
            ['name' => 'manage_subscriptions', 'description' => 'إدارة الاشتراكات'],
            ['name' => 'view_payments', 'description' => 'عرض المدفوعات'],
            
            // صلاحيات المتجر
            ['name' => 'manage_products', 'description' => 'إدارة المنتجات'],
            ['name' => 'manage_orders', 'description' => 'إدارة الطلبات'],
            
            // صلاحيات التوظيف
            ['name' => 'manage_jobs', 'description' => 'إدارة الوظائف'],
            ['name' => 'view_applications', 'description' => 'عرض طلبات التوظيف'],
            
            // صلاحيات الإعدادات
            ['name' => 'manage_settings', 'description' => 'إدارة إعدادات الموقع'],
            ['name' => 'view_analytics', 'description' => 'عرض التحليلات والإحصائيات'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }

        // إنشاء الأدوار
        $roles = [
            [
                'name' => 'super_admin',
                'description' => 'مدير عام - صلاحيات كاملة',
                'permissions' => Permission::all()->pluck('name')->toArray()
            ],
            [
                'name' => 'admin',
                'description' => 'مشرف - صلاحيات إدارة المحتوى والمستخدمين',
                'permissions' => [
                    'view_lessons', 'create_lessons', 'edit_lessons', 'delete_lessons', 'publish_lessons',
                    'view_videos', 'upload_videos', 'delete_videos',
                    'create_quizzes', 'edit_quizzes', 'view_quiz_results',
                    'create_cases', 'edit_cases', 'approve_cases',
                    'manage_users',
                    'view_payments',
                    'manage_products', 'manage_orders',
                    'manage_jobs', 'view_applications',
                    'view_analytics'
                ]
            ],
            [
                'name' => 'instructor',
                'description' => 'مدرب - يمكنه إنشاء وإدارة المحتوى التعليمي',
                'permissions' => [
                    'view_lessons', 'create_lessons', 'edit_lessons',
                    'view_videos', 'upload_videos',
                    'create_quizzes', 'edit_quizzes', 'view_quiz_results',
                    'create_cases', 'edit_cases',
                    'view_analytics'
                ]
            ],
            [
                'name' => 'student',
                'description' => 'طالب - يمكنه عرض المحتوى والتفاعل معه',
                'permissions' => [
                    'view_lessons',
                    'view_videos',
                    'view_quiz_results',
                ]
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleData['name']],
                ['description' => $roleData['description']]
            );

            // ربط الصلاحيات بالدور
            $permissionNames = $roleData['permissions'];
            $permissions = Permission::whereIn('name', $permissionNames)->get();
            $role->permissions()->syncWithoutDetaching($permissions->pluck('id'));
        }

        $this->command->info('تم إنشاء الأدوار والصلاحيات بنجاح');
    }
}
