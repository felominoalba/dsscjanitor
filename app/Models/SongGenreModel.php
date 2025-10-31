<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SongGenreModel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'song_id',
        'name',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }
}
