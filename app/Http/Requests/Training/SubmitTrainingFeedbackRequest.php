<?php

namespace App\Http\Requests\Training;

use Illuminate\Foundation\Http\FormRequest;

class SubmitTrainingFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        $participant = $this->route('participant');
        $user = $this->user();

        // Peserta itu sendiri atau HR
        if ($user->can('training.manage')) {
            return true;
        }

        return $user->employee?->id === $participant->employee_id;
    }

    public function rules(): array
    {
        return [
            'feedback_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
