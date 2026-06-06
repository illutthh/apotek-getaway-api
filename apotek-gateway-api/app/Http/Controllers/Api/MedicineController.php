<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicineController extends Controller
{
    public function index()
    {
        $medicines = Medicine::all();
        return response()->json([
            'message' => 'Daftar data obat berhasil diambil',
            'data' => $medicines
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_obat' => 'required|string|unique:medicines,kode_obat',
            'nama_obat' => 'required|string|min:3',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi pembuatan obat gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $medicine = Medicine::create($request->all());

        return response()->json([
            'message' => 'Obat baru berhasil ditambahkan ke database',
            'data' => $medicine
        ], 201);
    }
}