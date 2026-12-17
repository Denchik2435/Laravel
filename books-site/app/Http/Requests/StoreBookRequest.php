<?php

namespace App\Http\Requests;

use App\Validators\BookValidator;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // На GET (простий показ сторінки) валідувати нічого (звертання до метода)
        if (! $this->isMethod('post')) {
            return [];
        }

        return BookValidator::rules();
    }

    public function messages(): array
    {
        return BookValidator::messages();
    }
}
