<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // 1. GET: Menampilkan semua data mahasiswa
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Mahasiswa::all()
        ], 200);
    }

    // 2. POST: Menambah data mahasiswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas',
            'nama' => 'required',
            'jurusan' => 'required',
            'semester' => 'required|integer'
        ]);

        $mahasiswa = Mahasiswa::create($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditambahkan',
            'data' => $mahasiswa
        ], 201);
    }

    // 3. GET by ID: Menampilkan satu data mahasiswa
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        
        return response()->json(['status' => 'success', 'data' => $mahasiswa], 200);
    }

    // 4. PUT/PATCH: Mengupdate data mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nim' => 'sometimes|required|unique:mahasiswas,nim,'.$id,
            'nama' => 'sometimes|required',
            'jurusan' => 'sometimes|required',
            'semester' => 'sometimes|required|integer'
        ]);

        $mahasiswa->update($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diupdate',
            'data' => $mahasiswa
        ], 200);
    }

    // 5. DELETE: Menghapus data mahasiswa
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);
        
        if (!$mahasiswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $mahasiswa->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus'
        ], 200);
    }
}