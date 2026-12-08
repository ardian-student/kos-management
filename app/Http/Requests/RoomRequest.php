<?php

namespace App\Http\Requests;

use App\Enums\RoomStatus;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Room|null $room */
        $room = $this->route('room');
        $kos = Kos::query()->first();

        return [
            'nama' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'nama')
                    ->where('kos_id', $kos?->id)
                    ->ignore($room?->id),
            ],
            'tipe' => ['nullable', 'string', 'max:50'],
            'harga_bulanan' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(RoomStatus::class)],
            'tampil_publik' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'tampil_publik' => $this->boolean('tampil_publik'),
        ]);
    }
}
