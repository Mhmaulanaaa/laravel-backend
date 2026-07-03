<?php

namespace App\Http\Controllers\API\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Master\Poli;

class PoliController extends Controller
{
    public function index()
    {
        $data = Poli::orderBy('nama_poli', 'asc')->get();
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

        $data = Poli::create($request->all());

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
        if ($data) {
            $request->validate([
                'nama_poli' => 'required|string|max:255',
                'kode_poli' => 'required|string|max:10' . $poli_id . ',poli_id',
            ]);

            $data->update($request->all());

            return response()->json([
                'status' => 200,
                'message' => 'Data Poli Berhasil Diupdate',
                'data' => $data
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'Data Poli Tidak Ditemukan'
            ]);
        }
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
        return response()->json([
            'status' => true,
            'data' => [
                'total' => Poli::count()
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('query');

        $data = Poli::where('nama_poli', 'ILIKE', "%{$query}%")
            ->orWhere('kode_poli', 'ILIKE', "%{$query}%")
            ->orderBy('nama_poli', 'asc')
            ->get();

        return response()->json([
            'status' => 200,
            'message' => 'Data Poli Ditemukan',
            'data' => $data
        ]);
    }
}
