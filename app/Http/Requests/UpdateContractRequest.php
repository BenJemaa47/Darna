<?php

namespace App\Http\Requests;

use App\Models\Contract;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateContractRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $contract = $this->route('contract');

        return $contract instanceof Contract
            && $this->user() !== null
            && ($this->user()->role === 'admin'
                || ($this->user()->role === 'owner' && $contract->property?->owner_id === $this->user()->id));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', 'exists:users,id'],
            'contract_type' => ['required', 'in:rent,sale'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => ['required', 'in:active,completed,cancelled'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'client_id' => $this->route('contract')->client_id,
            'property_id' => $this->route('contract')->property_id,
        ]);
    }

    /**
     * Configure the validator instance.
     */
    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['client_id', 'contract_type', 'start_date', 'end_date'])) {
                return;
            }

            $contract = $this->route('contract');
            $client = User::find($this->integer('client_id'));

            if ($client && $client->role !== 'client') {
                $validator->errors()->add('client_id', 'Contracts must be assigned to a client account.');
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

            if ($this->input('status') === 'active' && Contract::where('property_id', $contract->property_id)
                ->where('status', 'active')
                ->whereKeyNot($contract->id)
                ->exists()) {
                $validator->errors()->add('status', 'This property already has another active contract.');
            }
        });
    }
}
