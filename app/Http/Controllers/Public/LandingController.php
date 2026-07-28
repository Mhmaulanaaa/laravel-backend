<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Inovasi;
use Illuminate\Http\JsonResponse;

class LandingController extends Controller
{
    public function home(): JsonResponse
    {
        $inovasi = Inovasi::query()
            ->where('is_active', true)
            ->where('is_delete', false)
            ->latest('created_at') // atau latest('tanggal')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->inovasi_id,
                    'kode' => $item->kode_inovasi,
                    'judul' => $item->judul,
                    'deskripsi' => $item->deskripsi,
                    'image' => $item->file
                        ? asset('uploads/inovasi/' . $item->file)
                        : null,
                ];
            });

        return response()->json([
            'status' => true,
            'message' => 'Landing Page',
            'data' => [
                'inovasi' => $inovasi,
            ]
        ]);
    }
}
