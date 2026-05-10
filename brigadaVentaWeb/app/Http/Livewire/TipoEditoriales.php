<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\TipoEditorial;
use Livewire\WithPagination;

class TipoEditoriales extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $selected_id,$tipo,$activo;
    public $tipoEditorial;
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {
        //$tipoEditoriales = TipoEditorial::all();
        $tipoEditoriales = TipoEditorial::where('tipo','like','%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        ->paginate(10);
        return view('livewire.editoriales.tipo-editoriales',compact('tipoEditoriales'));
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

        'tipo' => 'required',
        'activo' => 'required'

        ]);

        TipoEditorial::create([ 
            'tipo' => $this->tipo,
            'activo' => $this->activo
        ]);
        
        $this->resetInput();
		$this->emit('closeModal');
		session()->flash('message', 'Tipo Editorial Creada correctamente.');
    }

    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	
    private function resetInput()
    {
        
        $this->tipo = null;
        $this->activo = null;
    }

    public function edit($id)
    {
        $record = TipoEditorial::findOrFail($id);

        $this->selected_id = $id; 

        $this->tipo = $record->tipo;
        $this->activo = $record->activo;
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
        'tipo' => 'required',
        'activo' => 'required'
        ]);

        if ($this->selected_id) {
			$record = TipoEditorial::find($this->selected_id);
            $record->update([ 
            'tipo' => $this->tipo,
            'activo' => $this->activo

            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Tipo Editorial modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = TipoEditorial::where('id', $id);
            $record->delete();
        }
    }

    public function delete(TipoEditorial $tipoEditorial){
        $tipoEditorial->delete();
    }

}
