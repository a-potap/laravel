<?php

namespace App\Http\Requests\Api;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      title="Store Comment request",
 *      description="Store comment request body data",
 *      type="object",
 *      required={"name"},
 *     @OA\Xml(
 *         name="StoreCommentRequest"
 *     ),
 *     @OA\Property(
 *          property="iduser",
 *          title="User name",
 *          description="User name or nickname",
 *          example="Guest",
 *          type="string"
 *      ),
 *     @OA\Property(
 *          property="text",
 *          title="Comment text",
 *          description="Comment or message from user",
 *          example="Some comment text",
 *          type="string"
 *      )
 * )
 */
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
        $isAuthenticated = auth('sanctum')->check() || auth()->check();

        return [
            'blog_id' => 'required|integer|exists:blog,id',
            'iduser' => $isAuthenticated ? 'nullable|string|max:15' : 'required|string|max:15',
            'text' => [
                'required',
                'string',
                'max:1000',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (strip_tags((string) $value) !== (string) $value) {
                        $fail(__('validation.custom.text.no_html', ['attribute' => $attribute]));
                    }
                },
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'blog_id' => $this->route('blog') ?? $this->route('id') ?? $this->route()->parameter('blog'),
        ]);
    }
}
