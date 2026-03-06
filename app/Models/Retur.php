<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Retur extends Model
{
    use HasFactory;
    protected $table = 'table_retur';
    protected $fillable = ['id_retur', 'id_penjualan', 'id_pelanggan', 'serial_number', 'alasan_retur', 'tanggal'];
}
