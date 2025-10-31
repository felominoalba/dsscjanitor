<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Traits\Resources\Unwrappable;
use App\Http\Resources\Misc\DateTimeResource;
use App\Http\Resources\Enums\SongGenreResource;

class SongResource extends JsonResource
{
    use Unwrappable;

    public static $wrap = null;

    public function toArray(Request $request): array
    {
       return [
            'id' => $this->ulid,
            'title' => $this->title,
            'author' => $this->author,
            'genre' => $this->genre,
            'created_at' => DateTimeResource::make($this->created_at),
            'updated_at' => DateTimeResource::make($this->updated_at),
        ];
    }
}
