<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans'; // Pastikan nama tabel benar

    // Nonaktifkan timestamps jika kolom created_at dan updated_at tidak ada
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'alamat',
        'nomor_tlp'
    ];

    // Relasi dengan penjualan (jika diperlukan)
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}