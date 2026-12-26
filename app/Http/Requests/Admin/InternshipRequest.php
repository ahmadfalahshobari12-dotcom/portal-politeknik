<?php

namespace App\Http\Requests\Admin;

use App\Models\Internship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InternshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $internshipId = $this->route('id');

        return [
            'partner_id' => ['required', 'integer', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('internships', 'slug')->ignore($internshipId),
            ],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'work_mode' => ['required', Rule::in([
                Internship::WORK_MODE_ONSITE,
                Internship::WORK_MODE_HYBRID,
                Internship::WORK_MODE_REMOTE,
            ])],
            'duration' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'apply_url' => ['nullable', 'url', 'max:255'],
            'apply_email' => ['nullable', 'email', 'max:255'],
            'status' => ['required', Rule::in([Internship::STATUS_OPEN, Internship::STATUS_CLOSED])],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'partner_id' => 'mitra industri',
            'title' => 'judul lowongan',
            'slug' => 'slug',
            'description' => 'deskripsi',
            'requirements' => 'persyaratan',
            'location' => 'lokasi',
            'work_mode' => 'mode kerja',
            'duration' => 'durasi',
            'deadline' => 'batas pendaftaran',
            'apply_url' => 'URL lamaran',
            'apply_email' => 'email lamaran',
            'status' => 'status',
        ];
    }
}
