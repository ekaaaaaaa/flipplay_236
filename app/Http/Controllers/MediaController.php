<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MediaController extends Controller
{
    /**
     * GET /api/media
     *
     * Query string (semua opsional):
     *   ?search=one piece     -> cari berdasarkan judul
     *   ?aura=energy          -> filter aura: energy | melancholy | binge | all
     *   ?type=Anime           -> filter jenis: Anime | Manga | Drama | Light Novel
     *   ?per_page=5           -> jumlah data per halaman (1-50, default 10)
     */
    public function index(Request $request)
    {
        $request->validate([
            'search'   => ['nullable', 'string', 'max:100'],
            'aura'     => ['nullable', Rule::in(Media::AURAS)],
            'type'     => ['nullable', Rule::in(Media::TYPES)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [
            'aura.in'         => 'Aura harus salah satu dari: ' . implode(', ', Media::AURAS),
            'type.in'         => 'Jenis harus salah satu dari: ' . implode(', ', Media::TYPES),
            'per_page.max'    => 'per_page maksimal 50',
        ]);

        $media = Media::query()
            ->withCount('users')                       // jumlah pengguna yang mengoleksi
            ->search($request->query('search'))        // query scope
            ->aura($request->query('aura'))            // query scope
            ->ofType($request->query('type'))          // query scope
            ->orderBy('id')
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();                       // filter ikut terbawa di link halaman berikutnya

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{media}
     * Detail satu media beserta pengguna yang memasukkannya ke koleksi (eager loading).
     */
    public function show(Media $media)
    {
        return new MediaResource($media->loadCount('users')->load('users'));
    }

    /**
     * POST /api/media  -> 201 Created
     */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /**
     * PATCH /api/media/{media}
     */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media->loadCount('users')->load('users'));
    }

    /**
     * DELETE /api/media/{media}
     * Baris di pivot table ikut terhapus otomatis (cascadeOnDelete).
     */
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
