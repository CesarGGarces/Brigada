<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\EditorialesEvento;

class EditorialesController extends Controller
{
    //
    public function index()
    {
       // $eventos = Evento::all();
        
       // return view('admin.eventos.index',compact('eventos'));
       return view('admin.editoriales.index');
    }

    
}
