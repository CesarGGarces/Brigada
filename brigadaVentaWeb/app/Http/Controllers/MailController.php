<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CarpasRemateMailable;
use App\Models\EditorialesEvento;
use App\Models\Stand;

class MailController extends Controller
{
    /*public function SendEmail(){
        $details=[
            'title' => 'Correo test de la Brigata',
            'body' => 'Este es un ejemplo para enviar correos'
        ];

        Mail::to("dragon89maru@gmail.com")->send(new TestMail($details));
    }*/

    public function SendEmailCarpas(){
        $editorial = EditorialesEvento::select(['editoriales_eventos.id','stands.cantidad','editoriales_eventos.nombre_editorial','editoriales_eventos.carpa','editoriales_eventos.numero_stand','editoriales_eventos.correo'])
        ->join('stands', 'stands.id', '=', 'editoriales_eventos.id_stands')
        // ->where('editoriales_eventos.id_evento', '=', 2)
        ->where('editoriales_eventos.id', '=', 19)
        ->get(); 

        foreach($editorial as $key => $ed){
            $msg = 'El día  martes 1 de AGOSTO  entre las 11:00 y 14:00 hrs. les corresponde la descarga de su material  y mobiliario.';
        
            if($ed['cantidad'] >= 4){
                $msg='Como ustedes son de las editoriales que llevan más stands  le solicitamos hacer la descarga de su material y mobiliario  el lunes 31 de julio entre las 20:00 y 22:00 hrs.';
            }

            $mailMessage=[
                'title' => 'Correo de Confirmación del Registro al 16º Gran Remate de libros y Películas en el Monumento a la Revolución 2023. “Salva un libro no dejes que lo destruyan”',
                'body' => $editorial['0']['nombre_editorial'].', es un placer contar con su participación al 16º Remate de Libros en el Monumento a la Revolución 2023',
                'body2' => $msg,
                'body3' => 'Su stand es el Nº '.$editorial['0']['numero_stand'].', en la Carpa '.$editorial['0']['carpa'],
                'body4' => 'El lugar asignado para estacionar los vehículos es  sobre la calle José María Iglesias, enfrente de la Plaza. ',
                'body5' => 'Adjuntamos Plano General y el Plano de la Carpa B que es donde ustedes se encuentran ubicados.',
                'body6' => 'Se les asignará un tarjetón para no tener dificultades con las autoridades.',
                'carpaPDF' => 'Carpa_'.$editorial['0']['carpa'].'.pdf',
            ];

            $correo = new CarpasRemateMailable($mailMessage);
           // Mail::to($datos['correo'])->send($correo);
            Mail::to($editorial['0']['correo'])->send($correo);
        }
    }
}
