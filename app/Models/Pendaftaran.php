<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_daftar',
        'nama_pemohon',
        'tgl_daftar',
        'jadwal_datang',
        'jam_datang',
        'keperluan',  
        'berkas_ktp',
        'berkas_kk',
        'berkas_ijazah',
        'keterangan',
        'no_antrian'
    ];
}