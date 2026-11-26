<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'type'          => $this->type,
            'genres'        => $this->genres,
            'score'         => $this->score,
            'length'        => $this->length,
            'length_info'   => $this->length_info,     // accessor: "64 episode"
            'creator_label' => $this->creator_label,   // accessor: "Studio" / "Penulis" / "Negara"
            'creator'       => $this->creator,

            // Hanya muncul bila relasi/hitungan sudah dimuat (eager loading).
            'users_count'   => $this->whenCounted('users'),
            'users'         => UserResource::collection($this->whenLoaded('users')),

            // Hanya muncul saat media diambil lewat koleksi seorang pengguna.
            'added_at'      => $this->whenPivotLoaded('media_user', fn () => $this->pivot->created_at),

            'created_at'    => $this->created_at,
        ];
    }
}
