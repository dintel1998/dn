<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $names = [
            'أحمد محمد', 'فاطمة علي', 'محمد حسن', 'نورة Abdullah', 
            'خالد سعيد', 'مريم أحمد', 'عمر فاروق', 'سارة محمود',
            'يوسف إبراهيم', 'هند خالد', 'طارق جميل', 'ليلى حسن'
        ];
        
        $universities = [
            'جامعة الملك سعود',
            'جامعة القاهرة',
            'جامعة عين شمس',
            'جامعة بغداد',
            'جامعة دمشق',
            'جامعة عمان العربية',
            'جامعة الكويت',
            'جامعة الإمارات',
        ];

        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password123'),
            'full_name' => fake()->randomElement($names),
            'phone' => '+9665' . fake()->numericalify('########'),
            'user_type' => 'student',
            'profile_image' => null,
            'bio' => null,
            'specialization' => null,
            'academic_year' => fake()->numberBetween(1, 6),
            'university' => fake()->randomElement($universities),
            'subscription_type' => fake()->randomElement(['free', 'basic', 'pro']),
            'subscription_start_date' => now()->subMonths(fake()->numberBetween(0, 6)),
            'subscription_end_date' => now()->addMonths(fake()->numberBetween(1, 12)),
            'is_active' => true,
            'remember_token' => Str::random(10),
            'last_login' => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * إنشاء طالب
     */
    public function student(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_type' => 'student',
            'academic_year' => fake()->numberBetween(1, 6),
            'university' => fake()->randomElement([
                'جامعة الملك سعود',
                'جامعة القاهرة',
                'جامعة عين شمس',
            ]),
        ]);
    }

    /**
     * إنشاء مدرب
     */
    public function instructor(): static
    {
        $specializations = [
            'علاج الجذور',
            'جراحة الفم',
            'تقويم الأسنان',
            'طب أسنان الأطفال',
            'أمراض اللثة',
            'الحشوات التجميلية',
            'التركيبات السنية',
        ];

        return $this->state(fn (array $attributes) => [
            'user_type' => 'instructor',
            'specialization' => fake()->randomElement($specializations),
            'bio' => fake()->paragraph(2),
            'academic_year' => null,
            'university' => null,
        ]);
    }
}
