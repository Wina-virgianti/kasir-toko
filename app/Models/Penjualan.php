<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'pelanggan_id',
        'nomor_transaksi',
        'tanggal',
        'total',
        'tunai',
        'kembalian',
        'status',
        'subtotal',
        'pajak'
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id')->withDefault([
            'nama' => 'Pelanggan Umum',
            'telepon' => '-',
            'alamat' => '-',
        ]);
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'name' => 'Administrator',
        ]);
    }

    public function detil()
    {
        return $this->hasMany(DetilPenjualan::class, 'penjualan_id');
    }
}
