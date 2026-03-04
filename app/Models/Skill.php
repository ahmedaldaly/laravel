<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'proficiency_level',
        'proficiency_label',
        'icon',
        'color',
        'years_of_experience',
        'featured',
        'sort_order',
        'status',
        'related_projects',
        'certification_url',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'related_projects' => 'array',
        'years_of_experience' => 'integer',
        'proficiency_level' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
