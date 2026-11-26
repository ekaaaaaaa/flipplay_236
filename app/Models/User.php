<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Pengguna FlipPlay beserta koleksi media pribadinya.
 */
class User extends Model
{
    protected $fillable = ['name', 'email'];

    /**
     * Relasi many-to-many: satu User bisa mengoleksi banyak Media.
     * Dipanggil dengan $user->media() / $user->media.
     */
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_user', 'user_id', 'media_id')
            ->withTimestamps();
    }
}
