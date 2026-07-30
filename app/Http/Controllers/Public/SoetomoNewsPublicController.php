<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\SoetomoNews;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class SoetomoNewsPublicController extends Controller
{

    /**
     * Semua inovasi + search + pagination
     */
    public function index(Request $request): JsonResponse
    {

        $perPage = $request->get('per_page', 9);
        $query = SoetomoNews::query()
            ->where('is_active', true)
            ->where('is_delete', false);
        /**
         * SEARCH
         */
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {

                $q->where('judul', 'ILIKE', "%{$keyword}%")
                    ->orWhere('deskripsi', 'ILIKE', "%{$keyword}%")
                    ->orWhere('kode_soetomo_news', 'ILIKE', "%{$keyword}%");
            });
        }
        /**
         * PAGINATION
         */
        $data = $query
            ->latest('tanggal')
            ->paginate($perPage);

        /**
         * FORMAT DATA
         */
        $data->getCollection()
            ->transform(function ($item) {
                return [
                    'soetomo_news_id' => $item->soetomo_news_id,
                    'kode_soetomo_news' => $item->kode_soetomo_news,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'instansi' => $item->instansi,
                    'penulis' => $item->penulis,
                    'image' => $item->file
                        ? asset('uploads/soetomonews/' . $item->file)
                        : null,

                    'tanggal' => $item->tanggal,
                ];
            });
        return response()->json([
            'status' => 200,
            'message' => 'Data Soetomo News',
            'data' => $data
        ]);
    }

    /**
     * Detail SoetomoNews
     */
    public function show(int $id): JsonResponse
    {
        $data = SoetomoNews::query()
            ->where('soetomo_news_id', $id)
            ->where('is_active', true)
            ->where('is_delete', false)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Soetomo News tidak ditemukan'
            ], 404);
        }
        return response()->json([

            'status' => 200,
            'message' => 'Detail Soetomo News',
            'data' => [
                'soetomo_news_id' => $data->soetomo_news_id,
                'kode_soetomo_news' => $data->kode_soetomo_news,
                'judul' => $data->judul,
                'deskripsi' => $data->deskripsi,
                'instansi' => $data->instansi,
                'penulis' => $data->penulis,
                'image' => $data->file
                    ? asset('uploads/soetomonews/' . $data->file)
                    : null,
                'tanggal' => $data->tanggal,
                'created_at' => $data->created_at,
                'updated_at' => $data->updated_at,
            ]
        ]);
    }
    /**
     * Search khusus (optional)
     */
    public function search(Request $request): JsonResponse
    {
        $keyword = $request->keyword;
        $data = SoetomoNews::query()
            ->where('is_active', true)
            ->where('is_delete', false)
            ->where(function ($q) use ($keyword) {
                $q->where('judul', 'ILIKE', "%{$keyword}%")
                    ->orWhere('deskripsi', 'ILIKE', "%{$keyword}%");
            })
            ->latest('tanggal')
            ->paginate(9);
        return response()->json([
            'status' => 200,
            'message' => 'Pencarian Soetomo News',
            'data' => $data
        ]);
    }
}
