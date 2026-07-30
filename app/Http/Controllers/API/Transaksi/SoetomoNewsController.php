<?php

namespace App\Http\Controllers\API\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\SoetomoNews;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;


class SoetomoNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 5);

        $data = SoetomoNews::orderBy('soetomo_news_id', 'asc')
            ->paginate($perPage);

        return response()->json([
            'status' => 200,
            'message' => 'Data Semua Seotomo News',
            'data' => $data
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show($soetomo_news_id)
    {
        $data = SoetomoNews::find($soetomo_news_id);
        if ($data) {
            return response()->json([
                'status' => 200,
                'message' => 'Data Soetomo News Ditemukan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Soetomo News Tidak Ditemukan'
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $request->validate([
                'judul' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'instansi' => 'required|string',
                'penulis' => 'required|string',
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'tanggal' => 'required|date',
                'is_active' => 'required|boolean',
            ]);

            $lastSoetomoNews = SoetomoNews::orderByDesc('soetomo_news_id')->first();

            $number = $lastSoetomoNews
                ? ((int) substr($lastSoetomoNews->kode_soetomo_news, 3) + 1)
                : 1;

            $kodeSoetomoNews = 'SN' . str_pad($number, 3, '0', STR_PAD_LEFT);
            // Kode

            $fileName = null;

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $fileName = time() . '_' . $file->getClientOriginalName();

                $file->move(public_path('uploads/soetomonews'), $fileName);
            }
            // File

            $data = SoetomoNews::create([
                'kode_soetomo_news' => $kodeSoetomoNews,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'instansi' => $request->instansi,
                'penulis' => $request->penulis,
                'file' => $fileName,
                'tanggal' => $request->tanggal,
                'is_active' => $request->boolean('is_active'),
            ]);

            return response()->json([
                'status' => 201,
                'message' => 'Data berhasil ditambahkan',
                'data' => $data,
            ], 201);
        } catch (\Throwable $e) {

            return response()->json([
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $soetomo_news_id)
    {
        $data = SoetomoNews::find($soetomo_news_id);

        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Soetomo News Tidak Ditemukan',
            ], 404);
        }

        $request->validate([
            'kode_soetomo_news' => 'required|string|max:10',
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required|string',
            'instansi'    => 'required|string',
            'penulis'    => 'required|string',
            'file'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal'      => 'required|date',
            'is_active'    => 'required|boolean',
        ]);

        // Pakai file lama sebagai default
        $fileName = $data->file;

        // Jika upload file baru
        if ($request->hasFile('file')) {

            // Hapus file lama
            if (
                $data->file &&
                file_exists(public_path('uploads/soetomonews/' . $data->file))
            ) {
                unlink(public_path('uploads/soetomonews/' . $data->file));
            }

            // Upload file baru
            $file = $request->file('file');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/soetomonews'), $fileName);
        }

        $data->update([
            'kode_soetomo_news' => $request->kode_soetomo_news,
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'instansi'    => $request->instansi,
            'penulis'    => $request->penulis,
            'file'         => $fileName,
            'tanggal'      => $request->tanggal,
            'is_active'    => $request->boolean('is_active'),
            'updated_at'   => Carbon::now(),
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Data Soetomo News Berhasil Diupdate',
            'data' => $data->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($soetomo_news_id)
    {
        $data = SoetomoNews::find($soetomo_news_id);
        if ($data) {
            $data->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Data Soetomo News Berhasil Dihapus',
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Soetomo News Tidak Ditemukan',
            ]);
        }
    }

    public function count()
    {
        $total = SoetomoNews::count();

        $aktif = SoetomoNews::where('is_active', true)->count();

        $nonaktif = SoetomoNews::where('is_active', false)->count();

        return response()->json([
            'status' => true,
            'message' => 'Jumlah data Soetomo News',
            'data' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $nonaktif,
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = SoetomoNews::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_soetomo_news', 'ILIKE', "%{$keyword}%")
                    ->orWhere('judul', 'ILIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('kode_soetomo_news')) {
            $query->where('kode_soetomo_news', $request->kode_soetomo_news);
        }

        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN)
            );
        }

        $data = $query
            ->orderBy('kode_soetomo_news')
            ->limit(5)
            ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Soetomo News Tidak Ditemukan',
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Data Soetomo News Ditemukan',
                'data' => $data,
            ]);
        }
    }

    public function optionssoetomonews(Request $request)
    {
        $query = SoetomoNews::query()
            ->where('is_active', true);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_soetomo_news', 'ILIKE', "%{$keyword}%")
                    ->orWhere('judul', 'ILIKE', "%{$keyword}%");
            });
        }

        $data = $query
            ->orderBy('kode_soetomo_news')
            ->get([
                'kode_soetomo_news',
                'judul'
            ]);

        return response()->json([
            'data' => $data
        ]);
    }
}
