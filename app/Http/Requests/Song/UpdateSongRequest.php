<?php

namespace App\Http\Requests\Song;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateSongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'title' => [
                'string',
                'required',
                'max:200',
            ],
            'author' => [
                'string',
                'required',
                'max:200',
            ],
            'genre' => [
                'string',
                'required',
                'max:200',
            ],
        ];
    }
}
