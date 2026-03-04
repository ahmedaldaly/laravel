<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $table = 'experiences'; // اسم الجدول في قاعدة البيانات

    protected $fillable = [
        'company_name',
        'position',
        'employment_type',
        'location',
        'remote',
        'start_date',
        'end_date',
        'current_job',
        'description',
        'responsibilities',
        'achievements',
        'technologies_used',
        'company_website',
        'company_logo',
        'industry',
        'company_size',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'remote' => 'boolean',
        'current_job' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'responsibilities' => 'array',
        'achievements' => 'array',
        'technologies_used' => 'array',
        'sort_order' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
