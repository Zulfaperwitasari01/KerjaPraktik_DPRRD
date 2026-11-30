<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    protected $fillable = [
        'archive_id',
        'user_id',
        'recipient_user_id',
        'description',
        'disposition_date',
        'status',
        'attendance_photo_path',
        'minutes_path',
        'attended_at'
    ];

    protected $casts = [
        'disposition_date' => 'date',
        'attended_at' => 'datetime'
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_user_id');
    }
}