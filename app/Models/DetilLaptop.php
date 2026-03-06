<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetilLaptop extends Model
{
    use HasFactory;
    protected $table = 'table_detillaptop';
    protected $fillable = ['id_laptop', 'serial_number', 'merek', 'model'];
}
