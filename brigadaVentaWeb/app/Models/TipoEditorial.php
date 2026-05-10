<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoEditorial extends Model
{
    use HasFactory;

    protected $fillable = ['tipo','activo'];

    protected $table = "tipo_editorial";

    public function editoriales_eventos(){
        return $this->hasMany(EditorialesEvento::class);
    }
}