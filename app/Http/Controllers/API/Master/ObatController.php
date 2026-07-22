<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Master\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $data = Obat::orderBy('kode_obat', 'asc')->get();
        return response()->json([
            'status' => 200,
            'message' => 'Data Semua Obat',
            'data' => $data
        ]);
    }

    public function show($obat_id)
    {
        $data = Obat::find($obat_id);
        if ($data) {
            return response()->json([
                'status' => 200,
                'message' => 'Data Obat Ditemukan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Obat Tidak Ditemukan'
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat' => 'required|string|max:10',
            'nama_obat' => 'required|string|max:255',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'satuan' => 'required|string|max:50',
        ]);

        $data = Obat::create([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'is_active' => $request->is_active
        ]);

        if ($data) {
            return response()->json([
                'status' => 201,
                'message' => 'Data Obat Berhasil Ditambahkan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Data Obat Gagal Ditambahkan'
            ]);
        }
    }

    public function update(Request $request, $obat_id)
    {
        $data = Obat::find($obat_id);
        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Obat Tidak Ditemukan',
            ], 404);
        }

        $request->validate([
            'kode_obat' => 'required|string|max:10',
            'nama_obat' => 'required|string|max:255',
            'stok' => 'required|integer',
            'harga' => 'required|numeric',
            'satuan' => 'required|string|max:50',
        ]);

        $data->update([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'satuan' => $request->satuan,
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Data Obat Berhasil Diupdate',
            'data' => $data->fresh(),
        ]);
    }

    public function destroy($obat_id)
    {
        $data = Obat::find($obat_id);
        if ($data) {
            $data->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Data Obat Berhasil Dihapus'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Obat Tidak Ditemukan'
            ]);
        }
    }

    public function count()
    {
        $total = Obat::count();

        $aktif = Obat::where('is_active', true)->count();

        $nonaktif = Obat::where('is_active', false)->count();

        return response()->json([
            'status' => true,
            'message' => 'Jumlah data obat',
            'data' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $nonaktif,
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = Obat::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_obat', 'ILIKE', "%{$keyword}%")
                    ->orWhere('kode_obat', 'ILIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('kode_obat')) {
            $query->where('kode_obat', $request->kode_obat);
        }

        if ($request->filled('satuan')) {
            $query->where('satuan', $request->satuan);
        }

        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN)
            );
        }

        $data = $query->orderBy('kode_obat')->get();

        return response()->json([
            'status' => 200,
            'message' => 'Data Obat Ditemukan',
            'data' => $data
        ]);
    }
}
