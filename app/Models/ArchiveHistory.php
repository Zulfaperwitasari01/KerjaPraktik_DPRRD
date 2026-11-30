<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveHistory extends Model
{
    protected $fillable = [
        'archive_id',
        'user_id',
        'action'
    ];

    public function archive()
    {
        return $this->belongsTo(Archive::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}