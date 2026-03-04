<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'short_description',
        'description',
        'image',
        'gallery',
        'technologies',
        'category',
        'client',
        'project_url',
        'github_url',
        'demo_url',
        'start_date',
        'end_date',
        'status',
        'is_published',
        'is_featured',
        'sort_order',
        'features',
        'challenges',
        'solutions',
        'views_count',
    ];

    public $timestamps = true;


    protected $casts = [
        'title' => 'array',
        'short_description' => 'array',
        'description' => 'array',
        'technologies' => 'array',
        'gallery' => 'array',
        'features' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
    ];



    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors for easy retrieval of localized content
    public function getTitleAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getShortDescriptionAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getDescriptionAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    // Helpers to get raw translations
    public function getTranslations($attribute)
    {
        return $this->getAttributes()[$attribute] ? json_decode($this->getAttributes()[$attribute], true) : [];
    }
}
