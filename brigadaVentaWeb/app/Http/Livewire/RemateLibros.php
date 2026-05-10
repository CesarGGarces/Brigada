<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Publicacion;


class RemateLibros extends Component
{
    public $selected_id,$detalle,$publicacion,$activo;

    public $updateMode = false;

    protected $listeners = ['delete'];

    public function render()
    {

        /* $stands = Stand::join('eventos','stands.id_evento','=','eventos.id')
        ->where('detalle','like','%'.$this->search.'%')
        ->select('stands.id','eventos.evento','stands.detalle','stands.activo')
        
        ->orderBy($this->sort, $this->direction)
        ->paginate(10); 

        $SelectEventos = Evento::select(['id','evento'])->get();
*/
        $Publicaciones = Publicacion::select(['id','detalle','activo'])
        ->where('id',1)->get();      
        return view('livewire.remate.remate-libros',compact('Publicaciones')); 
        //return view('livewire.remate.remate-libros'); 
    }



    public function store()
    {
       /* $this->validate([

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
		session()->flash('message', 'Stand Creado correctamente.'); */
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
        $record = Publicacion::findOrFail($id);

        $this->selected_id = $id; 
        $this->detalle = $record->detalle;
        $this->activo = $record->activo;
		
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
        'detalle' => 'required',
        'activo' => 'required'
        ]);

        if ($this->selected_id) {
			$record = Publicacion::find($this->selected_id);
            $record->update([ 
            'detalle' => $this->detalle,
            'activo' => $this->activo

            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Remate modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = Publicacion::where('id', $id);
            $record->delete();
        }
    }

    public function delete(Publicacion $publicacion){
        $publicacion->delete();
    }
}
