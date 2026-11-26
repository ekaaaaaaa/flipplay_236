<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;

class UserController extends Controller
{
    /* ==================================================================
     |  CRUD standar Pengguna
     | ================================================================== */

    /** GET /api/users */
    public function index()
    {
        $users = User::withCount('media')->orderBy('id')->paginate(10);

        return UserResource::collection($users);
    }

    /** GET /api/users/{user}  -> pengguna beserta koleksi medianya */
    public function show(User $user)
    {
        return new UserResource($user->loadCount('media')->load('media'));
    }

    /** POST /api/users -> 201 Created */
    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    /** PATCH /api/users/{user} */
    public function update(StoreUserRequest $request, User $user)
    {
        $user->update($request->validated());

        return new UserResource($user);
    }

    /** DELETE /api/users/{user} */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json(['message' => 'Pengguna berhasil dihapus']);
    }

    /* ==================================================================
     |  Custom action: koleksi media pengguna (relasi many-to-many)
     | ================================================================== */

    /**
     * GET /api/users/{user}/collection
     * Menampilkan koleksi media milik seorang pengguna.
     */
    public function collection(User $user)
    {
        $media = $user->media()->orderByPivot('created_at', 'desc')->get();

        return MediaResource::collection($media)->additional([
            'meta' => [
                'user'  => $user->name,
                'total' => $media->count(),
            ],
        ]);
    }

    /**
     * POST /api/users/{user}/collection   body: { "media_id": 4 }
     * Menambahkan media ke koleksi pengguna (attach).
     *
     * 201 -> berhasil ditambahkan
     * 409 -> media sudah ada di koleksi (duplikat)
     * 422 -> media_id kosong / tidak ada di tabel media
     */
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated()['media_id'];

        // Pengecekan duplikat manual: Laravel tidak menolak ini secara otomatis.
        if ($user->media()->wherePivot('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        try {
            $user->media()->attach($mediaId);
        } catch (UniqueConstraintViolationException) {
            // Jaga-jaga bila dua request identik masuk bersamaan:
            // unique index di pivot table yang menolak yang kedua.
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
            'data'    => new MediaResource(Media::findOrFail($mediaId)),
        ], 201);
    }

    /**
     * DELETE /api/users/{user}/collection/{media}
     * Menghapus media dari koleksi pengguna (detach).
     *
     * 200 -> berhasil dihapus dari koleksi
     * 404 -> media tidak ada di koleksi pengguna tersebut
     */
    public function removeFromCollection(User $user, Media $media)
    {
        if (!$user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
