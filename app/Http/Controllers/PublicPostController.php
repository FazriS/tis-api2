<?php

namespace App\Http\Controllers;

use App\Services\PublicApiService;
use Illuminate\Http\JsonResponse;

class PublicPostController extends Controller
{
    /**
     * Mengambil semua postingan dari PublicApiService.
     *
     * @param PublicApiService $publicApiService
     * @return JsonResponse
     */
    public function getAllPosts(PublicApiService $publicApiService): JsonResponse
    {
        try {
            // Memanggil method getPosts dari service
            $posts = $publicApiService->getPosts();

            return response()->json([
                'success' => true,
                'message' => 'Posts grabbed from public API',
                'posts'   => $posts,
            ], 200);

        } catch (\Throwable $th) {
            // Menangani error jika terjadi kegagalan pada API eksternal
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data dari public API',
                'error'   => $th->getMessage(),
            ], 500);
        }
    }
}