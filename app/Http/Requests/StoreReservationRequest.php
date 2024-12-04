<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:255',
            'phone' => 'required|min:7|max:15',
            'reservation_date' => 'required',
            'number_of_people' => 'required|integer|between:1,20'
        ];
    }
}
