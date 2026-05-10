<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarioLibro extends Model
{
    use HasFactory;

    protected $fillable = ['titulo','autor','precio','num_existencia','codigo_barras','codigo_interno','activo'];

}