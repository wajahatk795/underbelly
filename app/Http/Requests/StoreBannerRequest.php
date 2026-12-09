<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimes:mp4,webm,ogg,ogv,avi,mov,mkv,m4v',
            'video2' => 'required|file|mimes:mp4,webm,ogg,ogv,avi,mov,mkv,m4v',
            'video_poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10000',
            'video2_poster' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:10000',
            'description' => 'nullable|string',
        ];
    }
}
