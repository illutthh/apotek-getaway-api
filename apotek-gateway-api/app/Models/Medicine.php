<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    use HasFactory;

    // Daftarkan kolom database yang boleh diisi secara massal
    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'stok',
        'harga'
    ];
}