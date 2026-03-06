<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetilPenjualan extends Model
{
    use HasFactory;
    protected $table = 'table_detilpenjualan';
    protected $fillable = ['id_detil', 'id_penjualan', 'serial_number', 'harga_jual'];

}
