<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles; // <-- 1. Tambahkan baris ini

class pelanggan extends Model
{
    use HasFactory;
    use HasRoles; // <-- 2. Tambahkan baris ini

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'alamat',
        'no_tlp',
    ];
}
