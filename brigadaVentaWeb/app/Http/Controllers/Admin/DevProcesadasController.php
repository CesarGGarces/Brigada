<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetalleVenta;
use App\Models\DevolucionesProcesada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Venta;

//use App\Models\EditorialesEvento;

class DevProcesadasController extends Controller
{
    //
    public function index($eventoId)
    {
        // 1. Ejecutar el procedimiento definiendo variables de salida (@total,@totalSalida,@libros,@librosSalida)
        DB::statement("CALL spGetDevolucionGeneral(@total,@descuento,@totalSalida,@libros,@librosSalida)");

        // 2. Consultar el valor de la variable de salida
        $devGeneral = DB::select("SELECT @total as total,@descuento as descuento,@totalSalida as totalSalida,@libros as libros,@librosSalida as librosSalida");
        $total = $devGeneral[0]->total;
        $descuento = $devGeneral[0]->descuento;
        $totalSalida = $devGeneral[0]->totalSalida;
        $libros = $devGeneral[0]->libros;
        $librosSalida = $devGeneral[0]->librosSalida;

       // libros vendidos que no estan en el inventario de salida
       $faltaInvSal = DetalleVenta::select('inventario_libros.titulo','detalle_ventas.id','detalle_ventas.id_inventario','detalle_ventas.id_venta','detalle_ventas.piezas','detalle_ventas.precio_venta','detalle_ventas.descuento','detalle_ventas.cancelado')
                            ->leftJoin('inventario_ferias', 'detalle_ventas.id_inventario', '=', 'inventario_ferias.id_inventario')
                            ->join('inventario_libros','detalle_ventas.id_inventario','=','inventario_libros.id')
                            ->join('ventas','detalle_ventas.id_venta','=','ventas.id')
                            ->where('ventas.id_evento',$eventoId)
                            ->whereNull('inventario_ferias.id_inventario')
                            ->get();

        // libros vendidos con descuento
       $conDescuento = DetalleVenta::select('inventario_libros.titulo','detalle_ventas.id','detalle_ventas.id_inventario','detalle_ventas.id_venta','detalle_ventas.piezas','detalle_ventas.precio_venta','detalle_ventas.descuento','detalle_ventas.cancelado')
                            ->join('inventario_libros','detalle_ventas.id_inventario','=','inventario_libros.id')
                            ->join('ventas','detalle_ventas.id_venta','=','ventas.id')
                            ->where('ventas.id_evento',$eventoId)
                            ->where('detalle_ventas.descuento', '>', 0)
                            ->get();

        $devProc = DevolucionesProcesada::select('monto_total','piezas')
                            ->where('id_evento',$eventoId)
                            ->get();

        $faltaTotal = DB::select('CALL spGetFaltantesDevolucion(?)',[$eventoId]);

        $excedentes = DB::select('CALL spGetExedentesDevolucion(?)',[$eventoId]);


       return view('admin.devoluciones.procesadas',compact('total','descuento','totalSalida','libros','librosSalida','faltaInvSal','faltaTotal','excedentes','conDescuento','devProc','eventoId'));
    }

    public function updateInvGeneral(Request $request){
        $idEvento = $request->evento;
        $monto = $request->monto;
        DB::statement('CALL spUpdateInvGen(?,@actualizados)',[$idEvento]);
        $repUpdate = DB::select("SELECT @actualizados as actualizados");
        $totActualizados = $repUpdate[0]->actualizados;

        if((float)$totActualizados > 0){
            DB::table('devoluciones_procesadas')->insert([
                'id_evento' => $idEvento,
                'monto_total' => $monto,
                'piezas' => $totActualizados,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json([
            'mensaje' => 'Actualizo correctamente',
            'actualizados' => $totActualizados
        ]);
    }


    
}