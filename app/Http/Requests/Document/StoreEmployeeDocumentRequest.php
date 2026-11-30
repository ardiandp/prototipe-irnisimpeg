<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('document.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'document_category_id' => ['required', 'exists:document_categories,id'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'document_file' => ['required', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'status' => ['nullable', 'in:verified,pending,rejected'],
            'verification_notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'Pegawai wajib dipilih.',
            'document_category_id.required' => 'Kategori dokumen wajib dipilih.',
            'title.required' => 'Judul dokumen wajib diisi.',
            'document_file.required' => 'File berkas dokumen wajib diunggah.',
            'document_file.max' => 'Ukuran file tidak boleh melebihi 10MB.',
            'document_file.mimes' => 'Format file yang diperbolehkan adalah PDF, JPG, PNG, DOC, atau DOCX.',
            'expiry_date.after_or_equal' => 'Tanggal kedaluwarsa harus sama atau setelah tanggal terbit.',
        ];
    }
}
