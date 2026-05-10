<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class CortesCajaController extends Controller
{
    //
    public function index()
    {
       // $eventos = Evento::all();
        
       // return view('admin.eventos.index',compact('eventos'));
       return view('admin.corte.index');
    }

    
}