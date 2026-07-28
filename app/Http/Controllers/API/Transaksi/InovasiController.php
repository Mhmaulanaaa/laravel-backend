<?php

namespace App\Http\Controllers\API\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi\Inovasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InovasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 5);

        $data = Inovasi::orderBy('inovasi_id', 'asc')
            ->paginate($perPage);

        return response()->json([
            'status' => 200,
            'message' => 'Data Semua Inovasi',
            'data' => $data
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($inovasi_id)
    {
        $data = Inovasi::find($inovasi_id);
        if ($data) {
            return response()->json([
                'status' => 200,
                'message' => 'Data Inovasi Ditemukan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Inovasi Tidak Ditemukan'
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
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
                'tanggal' => 'required|date',
                'is_active' => 'required|boolean',
            ]);

            $lastInovasi = Inovasi::orderByDesc('inovasi_id')->first();

            $number = $lastInovasi
                ? ((int) substr($lastInovasi->kode_inovasi, 3) + 1)
                : 1;

            $kodeInovasi = 'INV' . str_pad($number, 3, '0', STR_PAD_LEFT);
            // Kode

            $fileName = null;

            if ($request->hasFile('file')) {
                $file = $request->file('file');

                $fileName = time() . '_' . $file->getClientOriginalName();

                $file->move(public_path('uploads/inovasi'), $fileName);
            }
            // File

            $data = Inovasi::create([
                'kode_inovasi' => $kodeInovasi,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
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
    public function update(Request $request, $inovasi_id)
    {
        $data = Inovasi::find($inovasi_id);

        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Inovasi Tidak Ditemukan',
            ], 404);
        }

        $request->validate([
            'kode_inovasi' => 'required|string|max:10',
            'judul'        => 'required|string|max:255',
            'deskripsi'    => 'required|string',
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
                file_exists(public_path('uploads/inovasi/' . $data->file))
            ) {
                unlink(public_path('uploads/inovasi/' . $data->file));
            }

            // Upload file baru
            $file = $request->file('file');

            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('uploads/inovasi'), $fileName);
        }

        $data->update([
            'kode_inovasi' => $request->kode_inovasi,
            'judul'        => $request->judul,
            'deskripsi'    => $request->deskripsi,
            'file'         => $fileName,
            'tanggal'      => $request->tanggal,
            'is_active'    => $request->boolean('is_active'),
            'updated_at'   => Carbon::now(),
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Data Inovasi Berhasil Diupdate',
            'data' => $data->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($inovasi_id)
    {
        $data = Inovasi::find($inovasi_id);
        if ($data) {
            $data->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Data Inovasi Berhasil Dihapus',
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Inovasi Tidak Ditemukan',
            ]);
        }
    }

    public function count()
    {
        $total = Inovasi::count();

        $aktif = Inovasi::where('is_active', true)->count();

        $nonaktif = Inovasi::where('is_active', false)->count();

        return response()->json([
            'status' => true,
            'message' => 'Jumlah data inovasi',
            'data' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $nonaktif,
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = Inovasi::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_inovasi', 'ILIKE', "%{$keyword}%")
                    ->orWhere('judul', 'ILIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('kode_inovasi')) {
            $query->where('kode_inovasi', $request->kode_inovasi);
        }

        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN)
            );
        }

        $data = $query
            ->orderBy('kode_inovasi')
            ->limit(5)
            ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Inovasi Tidak Ditemukan',
            ]);
        } else {
            return response()->json([
                'status' => 200,
                'message' => 'Data Inovasi Ditemukan',
                'data' => $data,
            ]);
        }
    }

    public function optionsinovasi(Request $request)
    {
        $query = Inovasi::query()
            ->where('is_active', true);

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('kode_inovasi', 'ILIKE', "%{$keyword}%")
                    ->orWhere('judul', 'ILIKE', "%{$keyword}%");
            });
        }

        $data = $query
            ->orderBy('kode_inovasi')
            ->get([
                'kode_inovasi',
                'judul'
            ]);

        return response()->json([
            'data' => $data
        ]);
    }
}
