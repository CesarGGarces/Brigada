<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    use HasFactory;

    protected $fillable = ['evento','fecha','activo'];
    //relacion uno a muchos

   /* public function stands(){
        return $this->hasMany(Stand::class);
    }

    public function editoriales_eventos(){
        return $this->hasMany(EditorialesEvento::class);
    } */
}

