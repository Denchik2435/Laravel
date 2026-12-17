<?php

namespace App\Validators;

class BookValidator
{
    public static function rules(): array
    {
        return [
            'title'  => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'year'   => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
        ];
    }

    public static function messages(): array
    {
        return [
            'title.required'  => 'Вкажіть назву книги',
            'author.required' => 'Вкажіть автора',
            'year.required'   => 'Вкажіть рік видання',
            'year.integer'    => 'Рік має бути числом',
            'year.min'        => 'Рік не може бути меншим за 1000',
            'year.max'        => 'Рік не може бути в майбутньому',
        ];
    }
}
