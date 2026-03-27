<?php

namespace App\Http\Requests\Comment;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
     public function rules(): array
    {
      
        return [
            'name' => ['required','string','max:255',],
            'body' => ['required','string','max:255',],
            'email' => ['nullable', 'string'],
            'post_id' => 'required',
            'external_id' => 'nullable'
            
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The comment name is required.',
            'name.string' => 'The comment name must be a string.',
            'name.max' => 'The Post name must not exceed 255 characters.',

            'body.string' => 'The body must be a valid string.',
            'post_id.required' => 'Post is required',
        
        ];
    }
}
