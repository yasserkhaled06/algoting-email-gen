<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Email extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'emails';

    protected $fillable = [
        'lead_id',
        'template_id',
        'subject',
        'body',
        'status',
        'scheduled_for',
        'sent_at',
        'attempts',
        'error_message',
    ];

    protected $casts = [
        'scheduled_for' => 'datetime',
        'sent_at'       => 'datetime',
        'created_at'    => 'datetime',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function template()
    {
        return $this->belongsTo(EmailTemplate::class, 'template_id');
    }

    public function reminder()
    {
        return $this->hasOne(Reminder::class, 'email_id');
    }
}
