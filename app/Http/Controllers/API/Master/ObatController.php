<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Master\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $data = Obat::orderBy('nama_obat', 'asc')->get();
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

        $data = Obat::create($request->all());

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
        if ($data) {
            $request->validate([
                'kode_obat' => 'required|string|max:10 ' . $obat_id . ',obat_id',
                'nama_obat' => 'required|string|max:255',
                'stok' => 'required|integer',
                'harga' => 'required|numeric',
                'satuan' => 'required|string|max:50',
            ]);

            $data->update($request->all());

            return response()->json([
                'status' => 200,
                'message' => 'Data Obat Berhasil Diupdate',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Obat Tidak Ditemukan'
            ]);
        }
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
        return response()->json([
            'status' => true,
            'data' => [
                'total' => Obat::count()
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $data = Obat::where('nama_obat', 'ILIKE', "%{$query}%")
            ->orWhere('kode_obat', 'ILIKE', "%{$query}%")
            ->orderBy('nama_obat', 'asc')
            ->get();

        return response()->json([
            'status' => 200,
            'message' => 'Hasil Pencarian Obat',
            'data' => $data
        ]);
    }
}
