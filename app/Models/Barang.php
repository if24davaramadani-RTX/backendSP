<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @mixin \Illuminate\Database\Eloquent\Model
 */
class Barang extends Model
{
    use HasFactory;

    protected $table = 'tb_barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'nama_barang',
        'kategori',
        'merk',
        'jumlah',
        'kondisi',
        'lokasi',
        'tanggal_masuk',
        'keterangan',
        'foto_barang',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'tanggal_masuk' => 'date',
    ];
}
