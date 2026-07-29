<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Inovasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class InovasiPublicController extends Controller
{

    /**
     * Semua inovasi + search + pagination
     */
    public function index(Request $request): JsonResponse
    {

        $perPage = $request->get('per_page', 9);
        $query = Inovasi::query()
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
                    ->orWhere('kode_inovasi', 'ILIKE', "%{$keyword}%");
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
                    'inovasi_id' => $item->inovasi_id,
                    'kode_inovasi' => $item->kode_inovasi,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'image' => $item->file
                        ? asset('uploads/inovasi/' . $item->file)
                        : null,

                    'tanggal' => $item->tanggal,
                ];
            });
        return response()->json([
            'status' => 200,
            'message' => 'Data Inovasi',
            'data' => $data
        ]);
    }

    /**
     * Detail inovasi
     */
    public function show(int $id): JsonResponse
    {
        $data = Inovasi::query()
            ->where('inovasi_id', $id)
            ->where('is_active', true)
            ->where('is_delete', false)
            ->first();

        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data inovasi tidak ditemukan'
            ], 404);
        }
        return response()->json([

            'status' => 200,
            'message' => 'Detail Inovasi',
            'data' => [
                'inovasi_id' => $data->inovasi_id,
                'kode_inovasi' => $data->kode_inovasi,
                'judul' => $data->judul,
                'deskripsi' => $data->deskripsi,
                'image' => $data->file
                    ? asset('uploads/inovasi/' . $data->file)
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
        $data = Inovasi::query()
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
            'message' => 'Pencarian inovasi',
            'data' => $data
        ]);
    }
}
