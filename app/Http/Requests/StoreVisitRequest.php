<?php

namespace App\Http\Requests;

use App\Models\Property;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'client';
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
            'visit_date' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['property_id', 'visit_date'])) {
                return;
            }

            $property = Property::find($this->integer('property_id'));

            if (! $property || $property->status !== 'available') {
                $validator->errors()->add('property_id', 'Visits can only be requested for available properties.');

                return;
            }

            $visitDate = Carbon::parse($this->input('visit_date'));

            $conflict = Visit::query()
                ->where('property_id', $property->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->whereBetween('visit_date', [
                    $visitDate->copy()->subMinutes(59),
                    $visitDate->copy()->addMinutes(59),
                ])
                ->exists();

            if ($conflict) {
                $validator->errors()->add('visit_date', 'This property already has a pending or accepted visit near this time.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'visit_date.after' => 'The visit date must be in the future.',
        ];
    }
}
