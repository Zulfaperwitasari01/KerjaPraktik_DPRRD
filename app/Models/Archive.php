<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    protected $fillable = [
        'archive_number',
        'title',
        'description',
        'file_path',
        'archive_date',
        'category_id',
        'division',
        'status',
        'user_id'
    ];

    protected $casts = [
        'archive_date' => 'date'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dispositions()
    {
        return $this->hasMany(Disposition::class);
    }

    public function histories()
    {
        return $this->hasMany(ArchiveHistory::class);
    }

    public function letter()
    {
        return $this->hasOne(Letter::class);
    }
}