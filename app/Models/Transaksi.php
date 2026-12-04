<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis'; // sesuaikan kalau tabel kamu namanya 'transaksi'

    protected $fillable = [
        'id_pelanggan',
        'id_gedung',
        'tanggal',
        'jam_masuk',
        'jumlah_jam',
        'total_pembayaran',
        'keterangan'
    ];

    // RELASI INI YANG HILANG TADI
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id');
    }

    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'id_gedung', 'id');
    }

    // Biar di view bisa pakai $transaksi->pelanggan
    public function getNamaPelangganAttribute()
    {
        return $this->pelanggan ? $this->pelanggan->nama_lengkap : '-';
    }

    public function getNamaGedungAttribute()
    {
        return $this->gedung ? $this->gedung->nama_gedung : '-';
    }
}
