<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'lead_id',
        'call_id',
        'type',
        'scheduled_for',
        'status',
        'email_id',
    ];

    protected $casts = [
        'scheduled_for' => 'datetime',
        'created_at'    => 'datetime',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function call()
    {
        return $this->belongsTo(Call::class);
    }

    public function email()
    {
        return $this->belongsTo(Email::class, 'email_id');
    }
}
