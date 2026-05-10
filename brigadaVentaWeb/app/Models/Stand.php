<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stand extends Model
{
    use HasFactory;

        //relacion uno a muchos

        protected $table = "stands";
        
        protected $fillable = ['id_evento','detalle','activo','cantidad'];

        public function editoriales_eventos(){
            return $this->hasMany(EditorialesEvento::class);
        }
        //Relacion muchos a uno

        public function eventos(){
            return $this->belongsTo(Evento::class);
        }
}
