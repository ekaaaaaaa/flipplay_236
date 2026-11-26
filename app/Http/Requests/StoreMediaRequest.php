<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * POST   -> semua field wajib (required)
     * PATCH  -> hanya field yang dikirim yang divalidasi (sometimes)
     */
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        // Saat update, judul milik media itu sendiri tidak dianggap duplikat.
        $current   = $this->route('media');
        $currentId = $current instanceof Media ? $current->id : null;

        return [
            'title'    => [$presence, 'string', 'max:255', Rule::unique('media', 'title')->ignore($currentId)],
            'type'     => [$presence, Rule::in(Media::TYPES)],
            'genres'   => [$presence, 'array', 'min:1'],
            'genres.*' => ['string', 'max:50', 'distinct'],
            'score'    => ['nullable', 'numeric', 'between:0,10'],
            'length'   => [$presence, 'integer', 'min:1'],
            'creator'  => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'  => 'Judul media wajib diisi',
            'title.unique'    => 'Judul media sudah terdaftar',
            'title.max'       => 'Judul media maksimal 255 karakter',
            'type.required'   => 'Jenis media wajib diisi',
            'type.in'         => 'Jenis media harus salah satu dari: ' . implode(', ', Media::TYPES),
            'genres.required' => 'Genre wajib diisi',
            'genres.array'    => 'Genre harus berupa array, contoh: ["Action","Drama"]',
            'genres.min'      => 'Minimal satu genre harus diisi',
            'genres.*.distinct' => 'Genre tidak boleh duplikat',
            'score.numeric'   => 'Skor harus berupa angka',
            'score.between'   => 'Skor harus di antara 0 sampai 10',
            'length.required' => 'Jumlah episode/chapter/volume wajib diisi',
            'length.integer'  => 'Jumlah episode/chapter/volume harus berupa bilangan bulat',
            'length.min'      => 'Jumlah episode/chapter/volume minimal 1',
        ];
    }
}
