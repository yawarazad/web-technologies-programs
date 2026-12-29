<?php

namespace App\Http\Requests;

use App\Models\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-events');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['technical', 'cultural', 'sports'])],
            'venue' => ['required', 'string', 'max:80'],
            'starts_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'capacity' => ['nullable', 'integer', 'between:0,99999'],
            'status' => ['required', Rule::enum(Status::class)],
        ];
    }

    public function values(): array                  // tested values, time in UTC
    {
        $time = Carbon::parse($this->validated('starts_at'), 'Asia/Kolkata')->utc();
        return [...$this->validated(), 'starts_at' => $time];
    }
}
