<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $isAuthenticated = auth()->check();

        return [
            // Ensure the blog exists; table is named 'blog'
            'blog_id' => 'required|integer|exists:blog,id',
            // Only require name for guests; keep nullable for logged-in users
            'iduser' => $isAuthenticated ? 'nullable|string|max:15' : 'required|string|max:15',
            'text' => 'required|string',
            // Captcha required for guests only
            'captcha' => $isAuthenticated ? 'nullable' : 'required|captcha',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'blog_id' => $this->route('blog') ?? $this->route('id') ?? $this->route()->parameter('blog'),
        ]);
    }
}
