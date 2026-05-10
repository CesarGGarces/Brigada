<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\InventarioLibro;
use App\Models\Autor;
use App\Models\InventarioFeria;

class InventarioFeriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {$libros = InventarioFeria::select('id','id_evento','id_inventario','piezas')
        ->get();
        
       // return view('admin.eventos.index',compact('eventos'));
       return view('admin.inventario_ferias.index',compact('libros'));
    }


}