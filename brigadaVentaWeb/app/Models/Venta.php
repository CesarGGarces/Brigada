<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;
    protected $fillable = ['id_user','id_evento','total','cancelado','created_at','updated_at'];

    //protected $fillable = ['id_user','sub_total','descuento','ajuste','num_piezas','monto_total','comentario','created_at','updated_at'];

    //protected $fillable = ['id_user','sub_total','descuento','ajuste','num_piezas','monto_total','comentario','created_at','updated_at'];

    /*protected $fillable = ['evento','fecha','num_participantes','activo'];
    //relacion uno a muchos

    public function stands(){
        return $this->hasMany(Stand::class);
    }

    public function editoriales_eventos(){
        return $this->hasMany(EditorialesEvento::class);
    } */
}