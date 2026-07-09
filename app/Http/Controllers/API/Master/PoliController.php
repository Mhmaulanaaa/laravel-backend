<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Master\Poli;

class PoliController extends Controller
{
    public function index()
    {
        $data = Poli::orderBy('kode_poli', 'asc')->get();
        return response()->json([
            'status' => 200,
            'message' => 'Data Semua Poli',
            'data' => $data
        ]);
    }

    public function show($poli_id)
    {
        $data = Poli::find($poli_id);
        if ($data) {
            return response()->json([
                'status' => 200,
                'message' => 'Data Poli Ditemukan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Poli Tidak Ditemukan'
            ]);
        }
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'nama_poli' => 'required|string|max:255',
            'kode_poli' => 'required|string|max:10',
        ]);

        $data = Poli::create([
            'kode_poli' => $request->kode_poli,
            'nama_poli' => $request->nama_poli,
            'is_active' => $request->is_active,
        ]);

        if ($data) {
            return response()->json([
                'status' => 201,
                'message' => 'Data Poli Berhasil Ditambahkan',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Data Poli Gagal Ditambahkan'
            ]);
        }
    }

    public function update(Request $request, $poli_id)
    {
        $data = Poli::find($poli_id);

        if (!$data) {
            return response()->json([
                'status' => 404,
                'message' => 'Data Poli Tidak Ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_poli' => 'required|string|max:255',
            'kode_poli' => 'required|string|max:10' . $poli_id . ',poli_id',
            'is_active' => 'required|boolean',
        ]);

        $data->update([
            'kode_poli' => $request->kode_poli,
            'nama_poli' => $request->nama_poli,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Data Poli Berhasil Diupdate',
            'data' => $data->fresh(),
        ]);
    }

    public function destroy($poli_id)
    {
        $data = Poli::find($poli_id);
        if ($data) {
            $data->delete();
            return response()->json([
                'status' => 200,
                'message' => 'Data Poli Berhasil Dihapus'
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Poli Tidak Ditemukan'
            ]);
        }
    }

    public function count()
    {
        $total = Poli::count();

        $aktif = Poli::where('is_active', true)->count();

        $nonaktif = Poli::where('is_active', false)->count();

        return response()->json([
            'status' => true,
            'message' => 'Jumlah data poli',
            'data' => [
                'total' => $total,
                'aktif' => $aktif,
                'nonaktif' => $nonaktif,
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = Poli::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('nama_poli', 'ILIKE', "%{$keyword}%")
                    ->orWhere('kode_poli', 'ILIKE', "%{$keyword}%");
            });
        }

        if ($request->has('status')) {
            $query->where('is_active', filter_var($request->status, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('kode_poli')) {
            $query->where('kode_poli', $request->kode_poli);
        }

        $data = $query->orderBy('kode_poli')->get();

        return response()->json([
            'status' => 200,
            'message' => 'Data Poli Ditemukan',
            'data' => $data
        ]);
    }
}
