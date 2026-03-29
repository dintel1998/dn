<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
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
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'subscription_start_date' => 'date',
        'subscription_end_date' => 'date',
        'last_login' => 'datetime',
    ];

    /**
     * User types
     */
    const TYPE_STUDENT = 'student';
    const TYPE_INSTRUCTOR = 'instructor';
    const TYPE_ADMIN = 'admin';
    const TYPE_SUPER_ADMIN = 'super_admin';

    /**
     * Subscription types
     */
    const SUBSCRIPTION_FREE = 'free';
    const SUBSCRIPTION_BASIC = 'basic';
    const SUBSCRIPTION_PRO = 'pro';
    const SUBSCRIPTION_INSTITUTIONAL = 'institutional';

    /**
     * Check if user is student
     */
    public function isStudent(): bool
    {
        return $this->user_type === self::TYPE_STUDENT;
    }

    /**
     * Check if user is instructor
     */
    public function isInstructor(): bool
    {
        return $this->user_type === self::TYPE_INSTRUCTOR;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return in_array($this->user_type, [self::TYPE_ADMIN, self::TYPE_SUPER_ADMIN]);
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->user_type === self::TYPE_SUPER_ADMIN;
    }

    /**
     * Get lessons created by user
     */
    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'created_by');
    }

    /**
     * Get clinical cases created by user
     */
    public function clinicalCases(): HasMany
    {
        return $this->hasMany(ClinicalCase::class, 'created_by');
    }

    /**
     * Get quiz attempts
     */
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Get payments
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get live sessions as instructor
     */
    public function liveSessions(): HasMany
    {
        return $this->hasMany(LiveSession::class, 'instructor_id');
    }

    /**
     * Get session registrations
     */
    public function sessionRegistrations(): HasMany
    {
        return $this->hasMany(SessionRegistration::class);
    }

    /**
     * Get certificates
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Get orders
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get job applications
     */
    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    /**
     * Get notifications
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get roles
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * Check if user has role
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    /**
     * Check if user has permission
     */
    public function hasPermission(string $permission): bool
    {
        return $this->roles()->whereHas('permissions', function ($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();
    }

    /**
     * Assign role to user
     */
    public function assignRole(string $role): void
    {
        $roleId = Role::where('name', $role)->firstOrFail()->id;
        $this->roles()->syncWithoutDetaching([$roleId]);
    }
}
