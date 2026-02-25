<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $table = 'email_templates';

    protected $fillable = [
        'name',
        'subject',
        'body_html',
        'body_text',
        'variables_json',
        'category',
        'is_active',
        'version',
        'created_by',
    ];

    protected $casts = [
        'variables_json' => 'array',
        'is_active'      => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function emails()
    {
        return $this->hasMany(Email::class, 'template_id');
    }
}
