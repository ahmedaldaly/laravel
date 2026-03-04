<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $table = 'educations';

    protected $fillable = [
        'institution_name',
        'degree',
        'field_of_study',
        'grade',
        'start_date',
        'end_date',
        'currently_studying',
        'description',
        'activities',
        'achievements',
        'location',
        'institution_website',
        'institution_logo',
        'degree_type',
        'certificate_url',
        'certificate_image',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'institution_name' => 'array',
        'degree' => 'array',
        'field_of_study' => 'array',
        'grade' => 'array',
        'description' => 'array',
        'location' => 'array',
        'activities' => 'array',
        'achievements' => 'array',
        'currently_studying' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    // Accessors for multilingual content
    public function getInstitutionNameAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getDegreeAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getFieldOfStudyAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getGradeAttribute($value)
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

    public function getLocationAttribute($value)
    {
        $value = json_decode($value, true) ?? $value;
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? $value['ar'] ?? '';
        }
        return $value;
    }

    public function getTranslations($attribute)
    {
        return $this->getAttributes()[$attribute] ? json_decode($this->getAttributes()[$attribute], true) : [];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
