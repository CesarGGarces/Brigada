<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EditorialesEvento extends Model
{
    use HasFactory;

    //Relacion uno a muchos inversa
    protected $fillable = ['id_evento','id_tipo_editorial','id_stands','nombre_editorial','contacto','telefono','correo','nombre_stand','carpa','numero_stand','activo'];

    

    public function eventos(){
        return $this->belongsTo(Evento::class);
    }

    public function stands(){
        return $this->belongsTo(Stand::class);
    }



}
