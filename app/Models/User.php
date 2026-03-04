<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'first_name',
        'last_name',
        'title',
        'bio',
        'avatar',
        'favicon',
        'cv',
        'location',
        'website',
        'linkedin',
        'github',
        'facebook',
        'twitter',
        'phone',
        'date_of_birth',
        'is_active',
        'portfolio_views',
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
        'is_admin' => 'boolean',
        'is_active' => 'boolean',
        'date_of_birth' => 'date',
        'first_name' => 'array',
        'last_name' => 'array',
        'title' => 'array',
        'bio' => 'array',
        'location' => 'array',
        'portfolio_views' => 'integer',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->is_admin ?? false;
    }

    // Accessors for multilingual content
    public function getFirstNameAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getLastNameAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getTitleAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getNameAttribute($value)
    {
        if ($this->first_name || $this->last_name) {
            return trim($this->first_name . ' ' . $this->last_name);
        }
        return $value;
    }

    public function getBioAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getLocationAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    // Helper to get raw translations for forms
    public function getTranslations($attribute)
    {
        $value = $this->getAttributes()[$attribute] ?? null;
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : ['en' => $value, 'ar' => ''];
        }
        return is_array($value) ? $value : ['en' => '', 'ar' => ''];
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function educations()
    {
        return $this->hasMany(Education::class);
    }
}
