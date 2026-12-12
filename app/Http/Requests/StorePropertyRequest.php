<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && in_array($this->user()->role, ['owner', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'owner_id' => ['sometimes', 'integer', 'exists:users,id'],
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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->filled('owner_id') || $validator->errors()->has('owner_id')) {
                return;
            }

            $owner = User::find($this->integer('owner_id'));

            if ($owner && $owner->role !== 'owner') {
                $validator->errors()->add('owner_id', 'The selected property owner must have the owner role.');
            }
        });
    }
}
