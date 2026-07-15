<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'plan_expiry',
        'device_limit',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo_path) {
            $disk = config('jetstream.profile_photo_disk', 'public');

            return Storage::disk($disk)->url($this->profile_photo_path);
        }

        $hash = md5(strtolower(trim($this->email)));

        return "https://gravatar.com{$hash}?d=initials&s=200";
    }

    public function testRequests(): HasMany
    {
        return $this->hasMany(TestRequest::class, 'user_id');
    }

    public function testAssignments(): HasMany
    {
        return $this->hasMany(TestAssignment::class, 'engineer_id');
    }

    public function assignedTestRequests(): HasMany
    {
        return $this->hasMany(TestRequest::class, 'assigned_engineer_id');
    }

    public function testReports(): HasMany
    {
        return $this->hasMany(TestReport::class, 'engineer_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
