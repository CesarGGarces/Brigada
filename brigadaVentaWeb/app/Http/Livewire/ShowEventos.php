<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Evento;
use Livewire\WithPagination;

class ShowEventos extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';

    public $selected_id,$evento,$activo;
    public $fecha;
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {
       // $eventos = Evento::all();
        $eventos = Evento::where('evento','like','%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        ->paginate(10);
        return view('livewire.eventos.show-eventos',compact('eventos'));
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
		'evento' => 'required',
		//'fecha' => 'required',
        //'num_participantes' => 'required',
        ]);

        Evento::create([ 
			'evento' => $this->evento,
			'fecha' => $this->fecha,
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
        $this->evento = null;
		$this->fecha = null;
        $this->activo = null;  
    }

    public function edit($id)
    {
        $record = Evento::findOrFail($id);

        $this->selected_id = $id; 

        $this->evento = $record->evento;
		$this->fecha = $record->fecha;
        $this->activo = $record->activo; 
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
            'evento' => 'required',
            'fecha' => 'required',
        ]);

        if ($this->selected_id) {
			$record = Evento::find($this->selected_id);
            $record->update([ 
			'evento' => $this->evento,
			'fecha' => $this-> fecha,
            'activo' => $this->activo,
            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Evento modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = Evento::where('id', $id);
            $record->delete();
        }
    }

    public function delete(Evento $evento){
        $evento->delete();
    }

}
