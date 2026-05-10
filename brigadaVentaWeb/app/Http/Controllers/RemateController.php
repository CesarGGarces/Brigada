<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegRemateMailable;
use App\Mail\UpRemateMailable;
use App\Models\EditorialesEvento;
use App\Models\TipoEditorial;
use App\Models\Stand;
use App\Models\Evento;
use App\Models\Publicacion;

class RemateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $SelectTipoEditoriales = TipoEditorial::select(['id','tipo'])->get();
        $SelectEventos = Evento::select(['id','evento'])
                                ->where('activo',1)
                                ->get();
        
        $RemateForm = Publicacion::select(['activo'])
                                    ->where('publicacion','remateForm')
                                    ->get();
                                    
        return view('rematef',compact('SelectTipoEditoriales','SelectEventos','RemateForm'));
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

        $mailMessage=[
            'title' => 'Correo de Confirmación del Registro al 16º Gran Remate de libros y Películas en el Monumento a la Revolución 2023. “Salva un libro no dejes que lo destruyan”',
            'body' => 'Tu registro se guardo correctamente. En este correo te adjuntamos la carta compromiso.',
            'body2' => 'La asignación del lugar estara sujeta a disponibilidad',
            'body3' => 'Para continuar con tu registro, el viernes entras al mismo link y con tu correo.',
        ];

        $this->validate($request,$campos,$mensajes);
        //$datos = request()->all();
        $datos = request()->except('_token');
        if(EditorialesEvento::insert($datos)){
            $correo = new RegRemateMailable($mailMessage);
            Mail::to($datos['correo'])->send($correo);
            return redirect('/RemateLibros')->with('mensaje','correcto');
        }else{
            return redirect('/RemateLibros')->with('mensaje','error');
        }
        

        
        //return response()->json();
    }

    public function buscarStands($evento_id){
        
        $SelectStands = Stand::select(['id','detalle','cantidad'])
                                    ->where('id_evento',$evento_id)
                                    ->get();
        return response()->json($SelectStands);
    }

    public function buscarEditorialAjax($correo){
        

        $regUltimo = EditorialesEvento::select(['id_evento'])
        ->where('correo',$correo)
        ->orderBy('id_evento', 'DESC')
        ->first();
        
        if($regUltimo['id_evento'] == '2'){
            $editorial = EditorialesEvento::select(['editoriales_eventos.id','editoriales_eventos.id_evento','eventos.evento','tipo_editorial.tipo','stands.detalle','stands.tablones','stands.sillas','stands.cantidad','editoriales_eventos.nombre_editorial','editoriales_eventos.contacto','editoriales_eventos.telefono','editoriales_eventos.correo','editoriales_eventos.nombre_stand','editoriales_eventos.activo','editoriales_eventos.comp_pago','editoriales_eventos.carta_comp','editoriales_eventos.sit_fiscal'])
            ->join('eventos', 'eventos.id', '=', 'editoriales_eventos.id_evento')
            ->join('tipo_editorial', 'tipo_editorial.id', '=', 'editoriales_eventos.id_tipo_editorial')
            ->join('stands', 'stands.id', '=', 'editoriales_eventos.id_stands')
            ->where('correo',$correo)
            ->where('editoriales_eventos.id_evento', '=', 2)
            ->get(); 
        }elseif($regUltimo['id_evento'] == '1'){
            $editorial = EditorialesEvento::select(['editoriales_eventos.id_tipo_editorial','editoriales_eventos.id_evento','stands.cantidad','editoriales_eventos.nombre_editorial','editoriales_eventos.contacto','editoriales_eventos.telefono','editoriales_eventos.correo','editoriales_eventos.nombre_stand','editoriales_eventos.activo'])
            ->join('stands', 'stands.id', '=', 'editoriales_eventos.id_stands')
            ->where('editoriales_eventos.correo',$correo)
            ->where('editoriales_eventos.id_evento', '=', 1)
            ->get();
        }

        date_default_timezone_set('America/Mexico_City');
        $feActual = date("Y-m-d"); 
        $feAbrir = date("2023-07-07");
        $continuaReg = "1";
        $resta = strtotime($feActual)-strtotime($feAbrir);
        $dias = abs($resta / (24*3600));

        if( $feAbrir <= $feActual ){
            $continuaReg = "1";
         }
         $editorial->prepend($continuaReg,'paso2');
         $editorial->prepend($dias,'dias');
        return response()->json($editorial);
    }

    
    public function EditorialRegistradaAjax($correo){

        $editorial = EditorialesEvento::select(['editoriales_eventos.id','eventos.evento','tipo_editorial.tipo','stands.detalle','editoriales_eventos.nombre_editorial','editoriales_eventos.contacto','editoriales_eventos.telefono','editoriales_eventos.correo','editoriales_eventos.nombre_stand','editoriales_eventos.activo'])
        ->join('eventos', 'eventos.id', '=', 'editoriales_eventos.id_evento')
        ->join('tipo_editorial', 'tipo_editorial.id', '=', 'editoriales_eventos.id_tipo_editorial')
        ->join('stands', 'stands.id', '=', 'editoriales_eventos.id_stands')
        ->where('correo',$correo)
        ->where('editoriales_eventos.id_evento', '=', 2)
        ->get(); 

        return response()->json($editorial);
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
        $datos = request()->except(['_token','_method']);

        $regUp = EditorialesEvento::select(['nombre_editorial','correo'])
        ->where('id','=',$id)
        ->get();

        $mailMessage=[
            'title' => 'Tu Registro 2°Remate de libros 2023  fue concluido',
            'body' => 'Tus archivos  se guardaron correctamente.'
        ];
        
        if($request->hasFile('comp_pago')){

            $vowels = array(".", ",", "/", "(", ")", "#", "@");
            $nombre_carpeta = str_replace($vowels, "", $regUp['0']['nombre_editorial']);
          $datos['comp_pago']=$request->file('comp_pago')->store($nombre_carpeta,'public');
        }
        if($request->hasFile('carta_comp')){

            $vowels = array(".", ",", "/", "(", ")", "#", "@");
            $nombre_carpeta = str_replace($vowels, "", $regUp['0']['nombre_editorial']);
          $datos['carta_comp']=$request->file('carta_comp')->store($nombre_carpeta,'public');
        }
        if($request->hasFile('sit_fiscal')){

            $vowels = array(".", ",", "/", "(", ")", "#", "@");
            $nombre_carpeta = str_replace($vowels, "", $regUp['0']['nombre_editorial']);
          $datos['sit_fiscal']=$request->file('sit_fiscal')->store('factura/'.$nombre_carpeta,'public');
          $datos['comp_pago']=$request->file('comp_pago')->store('factura/'.$nombre_carpeta,'public');
        }
        
        if(EditorialesEvento::where('id','=',$id)->update($datos)){
            $correo = new UpRemateMailable($mailMessage);
            Mail::to($regUp['0']['correo'])->send($correo);
        }

        //return response()->json($datos);
        return redirect('/RemateLibros')->with('mensaje','correctoUp');;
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
