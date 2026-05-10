<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Venta;
use App\Models\InventarioLibro;
use App\Models\DetalleVenta;
use App\Models\Evento;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection\paginate;

class ShowVentasInventario extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';


    public $search3;
    public $sort = 'id';
    public $direction = 'desc';
    public $evento;
    public $updateMode = false;

    protected $listeners = ['delete','cancelartDetalle','activarDetalle'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {

        $ventas = Venta::select('users.name','ventas.id','ventas.id_user','ventas.folio','eventos.evento','ventas.created_at as fecha','ventas.total')
        ->join('users','ventas.id_user','=','users.id') 
        ->join('eventos','ventas.id_evento','=','eventos.id') 
        ->where('eventos.id',$this->search3)
        ->paginate(50); 



        $SelectEventos = Evento::select(['id','evento'])->get();


        return view('livewire.ventas.show-ventas-inventario',compact('SelectEventos','ventas'));
    }


    public function order($sort){

        if($this->sort == $sort){
            if($this->direction == 'desc'){
                $this->direction = 'asc';
            }else{
                $this->direction = 'desc';
            }
        }else{
            $this->sort = $sort;
            $this->direction = 'asc';
        }
        //$this->sort = $sort;
    }

    public function store()
    {
        $this->validate([

        'id_evento' => 'required',
        'id_tipo_editorial' => 'required',
        'id_stands' => 'required',
        'nombre_editorial' => 'required',
        'contacto' => 'required',
        'telefono' => 'required',
        'correo' => 'required',
        'nombre_stand' => 'required',
        'activo' => 'required'

        ]);

    }

    public function getDetalle($idVenta){
        $libroDet = DetalleVenta::select('detalle_ventas.id','inventario_libros.titulo','detalle_ventas.precio_venta','detalle_ventas.piezas','detalle_ventas.cancelado' )
        ->join('ventas','detalle_ventas.id_venta','=','ventas.id') 
        ->join('inventario_libros','detalle_ventas.id_inventario','=','inventario_libros.id') 
        ->where('ventas.id',$idVenta)
        ->get(); 

        $this->emit('get-detalle',$libroDet);

    }

    public function cancelartDetalle($idDetalle)
    {
        $record = DetalleVenta::find($idDetalle);
            $record->update([ 
                'cancelado' => 1,
            ]);
            $this->updateMode = false;
    }

    public function activarDetalle($idDetalle){
        $record = DetalleVenta::find($idDetalle);
            $record->update([ 
                'cancelado' => 0,
            ]);
            $this->updateMode = false;
    }

    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	


}
