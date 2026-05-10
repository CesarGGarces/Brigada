<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventarioVenta extends Model
{
    use HasFactory;

    protected $fillable = ['id_evento','codigo_barras','titulo','autor','precio','codigo_interno','num_vendidos','activo'];

}
