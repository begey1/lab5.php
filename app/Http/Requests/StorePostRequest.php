<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['sometimes', 'in:draft,published'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Назва допису обов’язкова.',
            'title.max' => 'Назва не повинна перевищувати 255 символів.',
            'content.required' => 'Текст допису обов’язковий.',
            'category_id.exists' => 'Вибрана категорія не існує.',
            'status.in' => 'Статус повинен бути draft або published.',
            'tags.array' => 'Теги повинні бути передані у вигляді масиву.',
            'tags.*.exists' => 'Один із вибраних тегів не існує.',
        ];
    }
}
