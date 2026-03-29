<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Database\Factories\UserFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * الحقول القابلة للتعبئة
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'full_name',
        'phone',
        'user_type',
        'profile_image',
        'bio',
        'specialization',
        'academic_year',
        'university',
        'subscription_type',
        'subscription_start_date',
        'subscription_end_date',
        'is_active',
        'email_verified_at',
        'remember_token',
        'last_login',
    ];

    /**
     * الحقول المخفية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل الحقول
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'last_login' => 'datetime',
        'subscription_start_date' => 'date',
        'subscription_end_date' => 'date',
    ];

    /**
     * إنشاء مصنع النموذج
     */
    protected static function newFactory()
    {
        return UserFactory::new();
    }

    /**
     * العلاقات
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'created_by');
    }

    public function clinicalCases()
    {
        return $this->hasMany(ClinicalCase::class, 'created_by');
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function sessionRegistrations()
    {
        return $this->hasMany(SessionRegistration::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * طرق المساعدة للصلاحيات
     */
    public function assignRole($roleName)
    {
        $role = Role::where('name', $roleName)->firstOrFail();
        $this->roles()->syncWithoutDetaching([$role->id]);
        return $this;
    }

    public function hasRole($roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function hasPermission($permissionName): bool
    {
        foreach ($this->roles as $role) {
            if ($role->hasPermission($permissionName)) {
                return true;
            }
        }
        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin') || $this->hasRole('super_admin');
    }

    public function isInstructor(): bool
    {
        return $this->hasRole('instructor');
    }

    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * التحقق من اشتراك نشط
     */
    public function hasActiveSubscription(): bool
    {
        if (!$this->subscription_end_date) {
            return false;
        }
        return $this->subscription_end_date->isFuture();
    }

    /**
     * الحصول على نوع الاشتراك
     */
    public function getSubscriptionTypeAttribute($value)
    {
        return $value ?? 'free';
    }
}
