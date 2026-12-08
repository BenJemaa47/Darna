<?php

namespace App\Http\Requests;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreContractRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['owner', 'admin'], true);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'property_id' => ['required', 'integer', 'exists:properties,id'],
            'client_id' => ['required', 'integer', 'exists:users,id'],
            'contract_type' => ['required', 'in:rent,sale'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => ['required', 'in:active,completed,cancelled'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['property_id', 'client_id', 'contract_type', 'start_date', 'end_date'])) {
                return;
            }

            $property = Property::with('owner')->find($this->integer('property_id'));
            $client = User::find($this->integer('client_id'));

            if (! $property) {
                return;
            }

            if ($this->user()->role === 'owner' && $property->owner_id !== $this->user()->id) {
                $validator->errors()->add('property_id', 'You can only create contracts for your own properties.');
            }

            if ($client && $client->role !== 'client') {
                $validator->errors()->add('client_id', 'Contracts must be assigned to a client account.');
            }

            if ($property->status !== 'available') {
                $validator->errors()->add('property_id', 'Only available properties can receive a new contract.');
            }

            if ($this->input('contract_type') === 'sale' && $this->filled('end_date')) {
                $validator->errors()->add('end_date', 'Sale contracts must not have an end date.');
            }

            if ($this->input('contract_type') === 'rent') {
                if (! $this->filled('end_date')) {
                    $validator->errors()->add('end_date', 'Rental contracts require an end date.');
                } elseif ($this->date('end_date')->lte($this->date('start_date'))) {
                    $validator->errors()->add('end_date', 'The rental end date must be after the start date.');
                }
            }

            if ($this->input('status') === 'active' && Contract::where('property_id', $property->id)->where('status', 'active')->exists()) {
                $validator->errors()->add('property_id', 'This property already has an active contract.');
            }
        });
    }
}
