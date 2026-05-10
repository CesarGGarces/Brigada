<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

use Exception;
use GuzzleHttp\Promise\Create;

class CorteHistorial extends Component
{

    public $total, $itemsQuantity; 

    public function render()
    {

        /*$cortes = Corte::select('users.name','cortes.total','cortes.libros','cortes.ventas','cortes.created_at')
        ->join('users','cortes.id_user','=','users.id')
        ->get(); */

        $cortes = Venta::select('users.name','ventas.id_user',DB::raw('DATE(ventas.created_at) as fecha'),DB::raw('sum(ventas.total) as total'),DB::raw('COUNT(*) as ventas'))
        ->join('users','ventas.id_user','=','users.id') 
        ->where('ventas.corte_caja',1)
        ->groupBy('users.name','ventas.id_user',DB::raw('DATE(ventas.created_at)'))
        ->get(); 

        return view('livewire.corte.corte-historial',compact('cortes'));
    }


}