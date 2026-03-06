<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;
    protected $table = 'table_laptop';
    protected $fillable = ['id_laptop', 'merek', 'model', 'harga', 'stok'];
}

