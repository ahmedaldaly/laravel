<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'company',
        'subject',
        'message',
        'inquiry_type',
        'budget_range',
        'timeline',
        'services_interested',
        'how_found_us',
        'newsletter_subscribe',
        'status',
        'is_read',
        'priority',
        'admin_notes',
        'replied_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'services_interested' => 'array',
        'newsletter_subscribe' => 'boolean',
        'is_read' => 'boolean',
        'replied_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
