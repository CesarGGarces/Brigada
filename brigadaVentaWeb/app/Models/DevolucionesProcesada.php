<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucionesProcesada extends Model
{
    use HasFactory;

    protected $fillable = ['id_evento','piezas','monto_total','created_at','updated_at'];

}