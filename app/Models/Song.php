<?php

namespace App\Models;

use App\Enums\SongGenre;
use App\Traits\HasUlid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Song extends Model
{
    use HasUlid;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'author',
        'genre',
    ];

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function genres(): HasMany
    {
        return $this->hasMany(SongGenre::class);
    }
}
