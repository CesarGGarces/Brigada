<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\InventarioLibro;
use App\Models\Autor;

class LibrosController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {$libros = InventarioLibro::select('id','codigo_barras','titulo','autor','precio','activo')
        ->get();
        
       // return view('admin.eventos.index',compact('eventos'));
       return view('admin.libros.index',compact('libros'));
    }


}