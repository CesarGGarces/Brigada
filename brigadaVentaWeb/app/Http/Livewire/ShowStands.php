<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Stand;
use App\Models\Evento;
use Livewire\WithPagination;

class ShowStands extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $selected_id,$id_evento,$detalle,$activo;
    public $stand;
    public $evento;
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {

         $stands = Stand::join('eventos','stands.id_evento','=','eventos.id')
        ->where('detalle','like','%'.$this->search.'%')
        ->select('stands.id','eventos.evento','stands.detalle','stands.activo')
        
        ->orderBy($this->sort, $this->direction)
        ->paginate(10); 

        $SelectEventos = Evento::select(['id','evento'])->get();

        
        return view('livewire.eventos.show-stands',compact('stands','SelectEventos'));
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
        'detalle' => 'required',
        'activo' => 'required'

        ]);

        Stand::create([ 
            'id_evento' => $this->id_evento,
            'detalle' => $this->detalle,
            'activo' => $this->activo
        ]);
        
        $this->resetInput();
		$this->emit('closeModal');
		session()->flash('message', 'Stand Creado correctamente.');
    }

    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	
    private function resetInput()
    {
        $this->detalle = null;
        $this->activo = null;
    }

    public function edit($id)
    {
        $record = Stand::findOrFail($id);

        $this->selected_id = $id; 

        $this->detalle = $record->detalle;
        $this->activo = $record->activo;
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
        'id_evento' => 'required',
        'detalle' => 'required',
        'activo' => 'required'
        ]);

        if ($this->selected_id) {
			$record = Stand::find($this->selected_id);
            $record->update([ 
            'id_evento' => $this->id_evento,
            'detalle' => $this->detalle,
            'activo' => $this->activo

            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Stand modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = Stand::where('id', $id);
            $record->delete();
        }
    }

    public function delete(Stand $stand){
        $stand->delete();
    }
}
