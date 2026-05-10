<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $fillable = ['id_venta','id_inventario','piezas','precio_venta','descuento','cancelado','created_at','updated_at'];
    // protected $fillable = ['id_venta','id_inventario_venta','piezas','created_at','updated_at'];
    /*protected $fillable = ['id_venta','id_inventario_venta','created_at','updated_at'];
    //relacion uno a muchos

    public function stands(){
        return $this->hasMany(Stand::class);
    }

    public function editoriales_eventos(){
        return $this->hasMany(EditorialesEvento::class);
    } */
}