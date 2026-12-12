<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $property = $this->route('property');

        return $property !== null && $this->user() !== null
            && ($this->user()->role === 'admin'
                || ($this->user()->role === 'owner' && $property->owner_id === $this->user()->id));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'type' => ['required', 'in:apartment,house,villa,land,commercial'],
            'transaction_type' => ['required', 'in:sale,rent'],
            'price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'surface' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'latitude' => ['nullable', 'numeric', 'between:30.20,37.55'],
            'longitude' => ['nullable', 'numeric', 'between:7.40,11.70'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:available,rented,sold'],
        ];
    }
}
