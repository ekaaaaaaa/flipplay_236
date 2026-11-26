<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'email'       => $this->email,

            // Hanya muncul bila relasi/hitungan sudah dimuat (eager loading).
            'media_count' => $this->whenCounted('media'),
            'media'       => MediaResource::collection($this->whenLoaded('media')),

            'created_at'  => $this->created_at,
        ];
    }
}
