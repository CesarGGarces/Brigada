<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class DescargaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    
    public function index()
    {
        
       /* $libros = Libro::select('libros.id','libros.titulo','libros.autor','libros.imagen','libros.libro_digital','libros.activo')
        ->paginate(16);

      
       return view('libros',compact('libros'));
                                          
        return view('rematef',compact('SelectTipoEditoriales','SelectEventos','RemateForm')); */
        return view('libros');
    }

    public function rutaPag(){

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $campos=[
            'nombre_editorial'=>'required|string',
            'contacto'=>'required|string',
            'telefono'=>'required',
            'correo'=>'required|email',
            'nombre_stand'=>'required|string',
            'id_tipo_editorial'=>'required|not_in:0',
            'id_evento'=>'required|not_in:0',
            'id_stands'=>'required|not_in:0',
        ];
        $mensajes=[
            'nombre_editorial.required'=>'El Nombre de la Editorial es Requerido',
            'contacto.required'=>'El Contacto es Requerido',
            'telefono.required'=>'El Telefono es Requerido',
            'correo.required'=>'El Correo es Requerido',
            'correo.email'=>'Ingredsar un correo valido',
            'nombre_stand.required'=>'El Nombre del Stand es Requerido',
            'id_tipo_editorial.required'=>'El Tipo de Editorial es Requerido',
            'id_tipo_editorial.not_in'=>'Seleccionar Tipo de Editorial',
            'id_evento.required'=>'El Evento es Requerido',
            'id_evento.not_in'=>'Seleccionar Evento',
            'id_stands.required'=>'El Stand es Requerido',
            'id_stands.not_in'=>'Seleccionar Stands',
        ];

        $this->validate($request,$campos,$mensajes);
        //$datos = request()->all();
        $datos = request()->except('_token');
       /* EditorialesEvento::insert($datos);

        return redirect('/RemateLibros')->with('mensaje','Guarsdado con éxito'); */
       // return response()->json($datos);
    }

    public function buscarStands($evento_id){
      /*  $SelectStands = Stand::select(['id','detalle'])
                                    ->where('id_evento',$evento_id)
                                    ->get();
        return response()->json($SelectStands); */
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
