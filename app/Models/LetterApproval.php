<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_id',
        'step_order',
        'role_type',
        'approver_title',
        'approver_name',
        'approver_nip',
        'user_id',
        'status',
        'action_date',
        'notes',
        'digital_signature'
    ];

    protected $casts = [
        'action_date' => 'datetime',
        'step_order' => 'integer'
    ];

    public function letter()
    {
        return $this->belongsTo(Letter::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
