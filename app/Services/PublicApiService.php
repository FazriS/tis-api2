<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class PublicApiService
{
    /**
     * Mengambil data postingan dari Public API JSONPlaceholder.
     *
     * @return array
     * @throws Exception
     */
    public function getPosts(): array
    {
        // Melakukan request GET dengan timeout 10 detik
        $response = Http::timeout(10)->get('https://jsonplaceholder.typicode.com/posts');

        // Proteksi jika request gagal (status 4xx atau 5xx)
        if ($response->failed()) {
            throw new Exception('Gagal mengambil data dari public API');
        }

        // Memproses data JSON menggunakan Collection Laravel
        return collect($response->json())
            ->map(function ($post) {
                return [
                    'id'     => $post['id'],
                    'title'  => $post['title'],
                    'body'   => $post['body'],
                    'userId' => $post['userId'],
                ];
            })
            ->values()
            ->all();
    }
}