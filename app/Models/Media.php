<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Entitas Media FlipPlay.
 *
 * Pada Modul 3, Anime / Manga / Drama / LightNovel adalah class turunan dari Media.
 * Pada Laravel, keempatnya disatukan menjadi satu Model dengan kolom "type",
 * dan perbedaan perilakunya (satuan durasi, label pembuat) ditangani lewat accessor.
 */
class Media extends Model
{
    /** Jenis media yang valid. */
    public const TYPES = ['Anime', 'Manga', 'Drama', 'Light Novel'];

    /** Filter "Aura" (mood) ala FlipPlay. */
    public const AURAS = ['all', 'energy', 'melancholy', 'binge'];

    /** Satuan durasi per jenis media (setara getLengthUnit() di Modul 3). */
    private const LENGTH_UNITS = [
        'Anime'       => 'episode',
        'Manga'       => 'chapter',
        'Drama'       => 'episode',
        'Light Novel' => 'volume',
    ];

    /** Label kolom "creator" per jenis media (Studio / Penulis / Negara). */
    private const CREATOR_LABELS = [
        'Anime'       => 'Studio',
        'Manga'       => 'Penulis',
        'Drama'       => 'Negara',
        'Light Novel' => 'Penulis',
    ];

    /** Genre yang mewakili aura tertentu (setara matchesAura() di Modul 3). */
    private const AURA_GENRES = [
        'energy'     => ['Action', 'Adventure', 'Fantasy'],
        'melancholy' => ['Drama', 'Romance', 'Slice of Life'],
    ];

    // Dinyatakan eksplisit supaya Laravel tidak menebak nama tabel dari kata "Media".
    protected $table = 'media';

    protected $fillable = ['title', 'type', 'genres', 'score', 'length', 'creator'];

    protected $casts = [
        'genres' => 'array',   // kolom JSON <-> array PHP
        'score'  => 'float',
        'length' => 'integer',
    ];

    /* ------------------------------------------------------------------
     |  Accessor & Mutator
     | ------------------------------------------------------------------ */

    /** Mutator: judul selalu disimpan tanpa spasi berlebih di awal/akhir. */
    protected function title(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => trim($value),
        );
    }

    /** Accessor: "64 episode", "1100 chapter", "27 volume". */
    protected function lengthInfo(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => ($attributes['length'] ?? 0)
                . ' ' . (self::LENGTH_UNITS[$attributes['type'] ?? ''] ?? 'unit'),
        );
    }

    /** Accessor: "Studio", "Penulis", atau "Negara" sesuai jenis media. */
    protected function creatorLabel(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $attributes) => self::CREATOR_LABELS[$attributes['type'] ?? ''] ?? 'Pembuat',
        );
    }

    /* ------------------------------------------------------------------
     |  Query Scope
     | ------------------------------------------------------------------ */

    /** Cari berdasarkan judul (tidak peka huruf besar/kecil pada collation bawaan MySQL). */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when(
            filled($keyword),
            fn (Builder $q) => $q->where('title', 'like', '%' . trim($keyword) . '%')
        );
    }

    /** Filter berdasarkan jenis media. */
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when(filled($type), fn (Builder $q) => $q->where('type', $type));
    }

    /**
     * Filter Aura:
     *  - energy     : genre penuh aksi/petualangan
     *  - melancholy : genre emosional
     *  - binge      : durasi pendek (1-24 unit), cocok dihabiskan sekaligus
     */
    public function scopeAura(Builder $query, ?string $aura): Builder
    {
        $aura = strtolower((string) $aura);

        if (isset(self::AURA_GENRES[$aura])) {
            return $query->where(function (Builder $q) use ($aura) {
                foreach (self::AURA_GENRES[$aura] as $genre) {
                    $q->orWhereJsonContains('genres', $genre);
                }
            });
        }

        if ($aura === 'binge') {
            return $query->whereBetween('length', [1, 24]);
        }

        return $query; // "all" atau kosong: tanpa filter
    }

    /* ------------------------------------------------------------------
     |  Relationship
     | ------------------------------------------------------------------ */

    /**
     * Relasi many-to-many: satu Media bisa dikoleksi banyak User.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user', 'media_id', 'user_id')
            ->withTimestamps();
    }
}
