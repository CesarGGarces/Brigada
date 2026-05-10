<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    use HasFactory;

    //Relacion uno a muchos inversa
    protected $fillable = ['autor','titulo','genero','clasificacion','anio_publicacion','imagen','libro_digital','activo'];
    

    

    /*public function autors(){
        return $this->belongsTo(Autor::class);
    }*/

}