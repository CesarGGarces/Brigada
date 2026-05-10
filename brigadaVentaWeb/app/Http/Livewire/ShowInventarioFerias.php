<?php

namespace App\Http\Livewire;

use App\Models\InventarioFeria;
use Livewire\Component;
use App\Models\Evento;
use App\Models\InventarioLibro;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class ShowInventarioFerias extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $showlist = false;

    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $selected_id,$libro,$titulo,$autor,$precio,$piezas,$codigo_barras,$codigo_interno,$activo;

    /**************** variables para el buscador***************** */
    public $showlist2 = false;
    //dato a buscar
    public $search2 = "";
    //Almacena los datos para sugerencia
    public $results;
    //Almacena los datos a los que se hicieron click
    public $product;
    /************************************************************ */
        
    public $updateMode = false;

    protected $listeners = ['delete','scan-code' => 'ScanCode',
                            'scan-found' => 'scan-found',
                            'removeItem' => 'removeItem' ,
                             'save_manual' => 'save_manual'                     
                            ];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function searchLibro(){
        if(!empty($this->search2)){
            $this->results = InventarioLibro::orderby('titulo', 'asc')
                ->select('*')
                ->where('titulo', 'like', '%' . $this->search2 . '%')
                ->get();
            $this->showlist2 = true;    
        }else{
            $this->showlist2 = false;
        }
    }

    public function getLibro($id = 0){
        $result = InventarioLibro::select('*')
            ->where('id', $id)
            ->first();
        
            $this->showlist2 = false; 
            $this->reset('search2'); 
         
          $this->emit('libro-ok',$result->id,$result->titulo);
    }

    public function render()
    {
        $eventos = Evento::select('id','evento')
        ->where('activo', 1)
        ->first();

        $libros = InventarioFeria::join('eventos','inventario_ferias.id_evento','=','eventos.id')
        ->join('inventario_libros','inventario_ferias.id_inventario','=','inventario_libros.id')
        ->where('inventario_libros.titulo','like','%'.$this->search.'%')
        ->where('eventos.activo',1)
        ->where('inventario_libros.activo',1)
        ->select('inventario_ferias.id','inventario_libros.titulo','inventario_libros.autor','inventario_libros.precio','inventario_ferias.piezas','eventos.evento','inventario_libros.codigo_barras','inventario_libros.codigo_interno')
        
        ->orderBy($this->sort, $this->direction)
        ->paginate(50); 

        return view('livewire.inventario_ferias.show-inventario-ferias',compact('libros','eventos'));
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
		'titulo' => 'required',
        'autor' => 'required',
        'precio' => 'required',
        'codigo_interno' => 'required',
        'num_existencia' => 'required',
		//'fecha' => 'required',
        //'num_participantes' => 'required',
        ]);

        InventarioLibro::create([ 
			'titulo' => $this->titulo,
			'autor' => $this->autor,
            'precio' => $this->precio,
            'num_existencia' => $this->num_existencia,
            'codigo_barras' => $this->codigo_barras,
            'codigo_interno' => $this->codigo_interno, 
            'activo' => $this->activo
        ]);
        
        $this->resetInput();
		$this->emit('closeModal');
		session()->flash('message', 'Evento Creado correctamente.');
    }

    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	
    private function resetInput()
    {	
        $this->titulo = null;
		$this->autor = null;
        $this->precio = null;
        $this->piezas = null;

    }

    public function edit($id)
    {
        $record = InventarioFeria::findOrFail($id);

        $this->selected_id = $id; 
        $this->piezas = $record->piezas; 
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([

            'piezas' => 'required',

        ]);

        if ($this->selected_id) {
			$record = InventarioFeria::find($this->selected_id);
            $record->update([ 
                'piezas' => $this->piezas,
            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Libro modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = InventarioFeria::where('id', $id);
            $record->delete();
        }
    }

    public function delete(InventarioFeria $evento){
        $evento->delete();
    }


    public function removeItem($libroId){
        if ($libroId) {
            $record = InventarioFeria::where('id', $libroId);
            $record->delete();
        }$this->emit('scan-ok','Libro eliminado');
    }

   

    public function ScanCode($barcode,$idEvento,$piezas)
    {
        $libros = InventarioLibro::where('codigo_barras',$barcode)->first();

        $existeLibro = InventarioFeria::select('inventario_ferias.id','inventario_ferias.piezas')
        ->join('inventario_libros','inventario_ferias.id_inventario','=','inventario_libros.id')
        ->where('inventario_libros.codigo_barras',$barcode)
        ->where('inventario_ferias.id_evento',$idEvento)
        ->first();
        
        if($libros == null || empty($libros)){
            
            $this->emit('scan-notfound',$barcode);
        }
        else{
                if($existeLibro == null || empty($existeLibro)){
                    DB::beginTransaction();
                    InventarioFeria::create([ 
                    'id_evento' => $idEvento,
                    'id_inventario' => $libros->id,
                    'piezas' => $piezas
                    ]);
                    DB::commit();
                }else{
                    $piezasTot = (int)$existeLibro->piezas + (int)$piezas;
                    $record = InventarioFeria::find($existeLibro->id);
                    $record->update([ 
                        'piezas' => $piezasTot,
                    ]);
                }
         
          $this->emit('scan-ok','Libro agregado');
        }   
    }

    public function save_manual($idLibro,$idEvento){
        DB::beginTransaction();
                InventarioFeria::create([ 
                'id_evento' => $idEvento,
                'id_inventario' => $idLibro,
                'piezas' => 1
                ]);
                DB::commit();
    }
    

}
