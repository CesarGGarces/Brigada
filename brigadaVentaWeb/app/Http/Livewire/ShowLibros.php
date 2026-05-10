<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\InventarioLibro;
use Livewire\WithPagination;

class ShowLibros extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $selected_id,$libro,$titulo,$autor,$precio,$num_existencia,$codigo_barras,$codigo_interno,$activo;
        
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {
  
        $libros = InventarioLibro::where('titulo','like','%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        ->paginate(10);
        return view('livewire.libros.show-libros',compact('libros'));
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
        'codigo_barras' => 'required',
        'activo' => 'required',
		//'fecha' => 'required',
        //'num_participantes' => 'required',
        ]);

        $libro_E = InventarioLibro::where('codigo_barras',$this->codigo_barras)->first();
       // $libro_E = null;
        if($libro_E == null || empty($libro_E)){
            InventarioLibro::create([ 
		    	'titulo' => $this->titulo,
		    	'autor' => $this->autor,
                'precio' => $this->precio,
                'num_existencia' => $this->num_existencia,
                'codigo_barras' => $this->codigo_barras,
                'codigo_interno' => $this->codigo_interno, 
                'activo' => $this->activo
            ]);
        }else{
            $this->emit('scan-found',$libro_E->titulo);
        }
        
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
        $this->num_existencia = null;
        $this->codigo_barras = null;
        $this->codigo_interno = null; 
        $this->activo = null;  
    }

    public function edit($id)
    {
        $record = InventarioLibro::findOrFail($id);

        $this->selected_id = $id; 

        $this->titulo = $record->titulo; 
		$this->autor = $record->autor; 
        $this->precio = $record->precio; 
        $this->num_existencia = $record->num_existencia; 
        $this->codigo_barras = $record->codigo_barras; 
        $this->codigo_interno = $record->codigo_interno; 
        $this->activo = $record->activo; 
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
            'titulo' => 'required',
            'autor' => 'required',
            'precio' => 'required',
            'codigo_interno' => 'required',
            'num_existencia' => 'required',
        ]);

        if ($this->selected_id) {
			$record = InventarioLibro::find($this->selected_id);
            $record->update([ 
                'titulo' => $this->titulo,
                'autor' => $this->autor,
                'precio' => $this->precio,
                'num_existencia' => $this->num_existencia,
                'codigo_barras' => $this->codigo_barras,
                'codigo_interno' => $this->codigo_interno,
                'activo' => $this->activo,
            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Libro modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = InventarioLibro::where('id', $id);
            $record->delete();
        }
    }

    public function delete(InventarioLibro $evento){
        $evento->delete();
    }

}
