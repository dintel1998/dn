<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subscriptions = [
            [
                'name' => 'free',
                'price_monthly' => 0,
                'price_yearly' => 0,
                'features' => [
                    'الوصول للدروس المجانية فقط',
                    'مشاهدة 5 فيديوهات شهرياً',
                    'لا يشمل الشهادات',
                    'لا يشمل الجلسات المباشرة',
                ],
                'max_videos_per_month' => 5,
                'max_simulations' => 2,
                'has_certificate' => false,
                'has_live_sessions' => false,
                'live_sessions_count' => 0,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'basic',
                'price_monthly' => 29.99,
                'price_yearly' => 299.99,
                'features' => [
                    'الوصول لجميع الدروس الأساسية',
                    'مشاهدة 30 فيديو شهرياً',
                    'شهادات إتمام الدروس',
                    'الوصول لـ 5 محاكيات شهرياً',
                    'دعم فني عبر البريد',
                ],
                'max_videos_per_month' => 30,
                'max_simulations' => 5,
                'has_certificate' => true,
                'has_live_sessions' => false,
                'live_sessions_count' => 0,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'pro',
                'price_monthly' => 59.99,
                'price_yearly' => 599.99,
                'features' => [
                    'الوصول الكامل لجميع المحتويات',
                    'فيديوهات غير محدودة',
                    'جميع الشهادات بما فيها CME',
                    'محاكيات غير محدودة',
                    'حضور جلستين مباشرتين شهرياً',
                    'أولوية الدعم الفني',
                    'خصم 20% على المتجر',
                ],
                'max_videos_per_month' => null,
                'max_simulations' => null,
                'has_certificate' => true,
                'has_live_sessions' => true,
                'live_sessions_count' => 2,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'institutional',
                'price_monthly' => 199.99,
                'price_yearly' => 1999.99,
                'features' => [
                    'كل ميزات باقة Pro',
                    'حتى 10 حسابات مستخدمين',
                    'لوحة تحكم للمؤسسة',
                    'تقارير مفصلة عن تقدم الطلاب',
                    'جلسات مباشرة غير محدودة',
                    'دعم فني مخصص',
                    'تخصيص المحتوى حسب الحاجة',
                ],
                'max_videos_per_month' => null,
                'max_simulations' => null,
                'has_certificate' => true,
                'has_live_sessions' => true,
                'live_sessions_count' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($subscriptions as $subscriptionData) {
            Subscription::create($subscriptionData);
        }

        $this->command->info('تم إنشاء باقات الاشتراك بنجاح');
    }
}
