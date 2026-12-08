<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Database\Factories\RoomFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['kos_id', 'nama', 'tipe', 'harga_bulanan', 'deskripsi', 'status', 'tampil_publik'])]
class Room extends Model
{
    /** @use HasFactory<RoomFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => RoomStatus::class,
            'tampil_publik' => 'boolean',
            'harga_bulanan' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Kos, $this>
     */
    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class);
    }

    /**
     * @return HasMany<RoomFacility, $this>
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(RoomFacility::class);
    }

    /**
     * @return HasMany<RoomPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(RoomPhoto::class)->orderBy('urutan');
    }

    /**
     * @return HasMany<Occupancy, $this>
     */
    public function occupancies(): HasMany
    {
        return $this->hasMany(Occupancy::class);
    }

    /**
     * @return HasOne<Occupancy, $this>
     */
    public function activeOccupancy(): HasOne
    {
        return $this->hasOne(Occupancy::class)->where('aktif', true);
    }

    /**
     * @param  Builder<Room>  $query
     */
    public function scopeTampilPublik(Builder $query): void
    {
        $query->where('tampil_publik', true);
    }

    /**
     * @param  Builder<Room>  $query
     */
    public function scopeTersedia(Builder $query): void
    {
        $query->where('status', RoomStatus::Tersedia->value);
    }

    public function hasActiveOccupancy(): bool
    {
        return $this->activeOccupancy()->exists();
    }
}
