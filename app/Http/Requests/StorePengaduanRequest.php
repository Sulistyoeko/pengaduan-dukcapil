<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pengaduan dapat dibuat oleh tamu maupun user login
    }

    public function rules(): array
    {
        return [
            'kategori_id'   => ['required', 'exists:kategori_pengaduan,id'],
            'judul'         => ['required', 'string', 'max:150'],
            'deskripsi'     => ['required', 'string', 'min:10'],
            'nama_pelapor'  => ['required', 'string', 'max:100'],
            'nik_pelapor'   => ['nullable', 'digits:16'],
            'no_hp_pelapor' => ['required', 'string', 'max:20'],
            'email_pelapor' => ['nullable', 'email', 'max:100'],
            'prioritas'     => ['nullable', 'in:rendah,sedang,tinggi'],
            'lampiran'      => ['nullable', 'array', 'max:5'],
            'lampiran.*'    => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Kategori layanan wajib dipilih.',
            'deskripsi.min'        => 'Deskripsi pengaduan minimal 10 karakter.',
            'nik_pelapor.digits'   => 'NIK harus terdiri dari 16 digit angka.',
            'lampiran.*.mimes'     => 'Lampiran harus berupa file JPG, PNG, atau PDF.',
        ];
    }
}
