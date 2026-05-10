<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Venta;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class CorteCaja extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $selected_id,$activo;
    public $fecha;
    public $updateMode = false;

    protected $listeners = ['delete','CorteEjec' => 'CorteEjec'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {
       // $eventos = Evento::all();
        //$ventas = Venta::select('users.name','ventas.id_user',DB::raw('sum(ventas.num_piezas) as libros','sum(ventas.monto_total) as total'),DB::raw('sum(ventas.monto_total) as total'),DB::raw('COUNT(*) as ventas'))
        $ventas = Venta::select('users.name','ventas.id_user',DB::raw('DATE(ventas.created_at) as fecha'),DB::raw('sum(ventas.total) as total'),DB::raw('COUNT(*) as ventas'))
        ->join('users','ventas.id_user','=','users.id') 
        ->where('ventas.corte_caja',0)
        ->groupBy('users.name','ventas.id_user',DB::raw('DATE(ventas.created_at)'))
        ->get(); 

        return view('livewire.corte.corte-caja',compact('ventas'));
    }

    public function CorteEjec($fechaCorte,$usuarioId){
        DB::beginTransaction();
            DB::table('ventas')
            ->where('id_user', $usuarioId)
            ->where('created_at', 'LIKE', '%'.$fechaCorte.'%')
            ->update(['corte_caja' => 1]);
        DB::commit();
        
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

   
    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	
    

    public function destroy($id)
    {
        if ($id) {
            $record = Venta::where('id', $id);
            $record->delete();
        }
    }

    public function delete(Venta $evento){
        $evento->delete();
    }

}