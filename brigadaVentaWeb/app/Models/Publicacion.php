<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory;

        //relacion uno a muchos

        protected $table = "publicaciones";

        protected $fillable = ['publicacion','detalle','activo'];

        
}
