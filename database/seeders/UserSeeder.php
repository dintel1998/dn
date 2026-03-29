<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء المدير العام
        $superAdmin = User::create([
            'username' => 'superadmin',
            'email' => 'superadmin@dentaledupro.com',
            'password' => Hash::make('password123'),
            'full_name' => 'المدير العام',
            'phone' => '+966500000000',
            'user_type' => 'super_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super_admin');

        // إنشاء مشرف
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@dentaledupro.com',
            'password' => Hash::make('password123'),
            'full_name' => 'مشرف الموقع',
            'phone' => '+966500000001',
            'user_type' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // إنشاء مدرب
        $instructor = User::create([
            'username' => 'instructor',
            'email' => 'instructor@dentaledupro.com',
            'password' => Hash::make('password123'),
            'full_name' => 'د. أحمد محمد',
            'phone' => '+966500000002',
            'user_type' => 'instructor',
            'specialization' => 'علاج الجذور',
            'bio' => 'استشاري علاج جذور الأسنان، خبرة 15 عاماً في التدريس والعلاج',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $instructor->assignRole('instructor');

        // إنشاء طالب
        $student = User::create([
            'username' => 'student',
            'email' => 'student@dentaledupro.com',
            'password' => Hash::make('password123'),
            'full_name' => 'محمد علي',
            'phone' => '+966500000003',
            'user_type' => 'student',
            'academic_year' => 3,
            'university' => 'جامعة الملك سعود',
            'subscription_type' => 'free',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $student->assignRole('student');

        // إنشاء طلاب إضافيين للتجربة
        User::factory()->count(10)->create()->each(function ($user) {
            $user->assignRole('student');
        });

        $this->command->info('تم إنشاء المستخدمين التجريبيين بنجاح');
        $this->command->info('=====================================');
        $this->command->info('بيانات الدخول للتجربة:');
        $this->command->info('-------------------------------------');
        $this->command->info('المدير العام: superadmin@dentaledupro.com / password123');
        $this->command->info('مشرف: admin@dentaledupro.com / password123');
        $this->command->info('مدرب: instructor@dentaledupro.com / password123');
        $this->command->info('طالب: student@dentaledupro.com / password123');
    }
}
