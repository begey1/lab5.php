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
            'body' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'min:1'],
            'published_at' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Назва публікації обов’язкова.',
            'title.max' => 'Назва не повинна перевищувати 255 символів.',
            'body.required' => 'Текст публікації обов’язковий.',
            'category_id.required' => 'Необхідно вибрати категорію.',
            'category_id.integer' => 'Ідентифікатор категорії повинен бути числом.',
            'published_at.required' => 'Необхідно вказати дату публікації.',
            'published_at.date' => 'Дата публікації має неправильний формат.',
        ];
    }
}
