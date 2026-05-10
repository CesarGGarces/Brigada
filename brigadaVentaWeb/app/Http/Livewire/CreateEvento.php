<?php

namespace App\Http\Livewire;

use Livewire\Component;

class CreateEvento extends Component
{
    public $selected_id,$evento,$fecha,$num_participantes,$activo;
    public $updateMode = false;

    public $open = true;
    public function render()
    {
        return view('livewire.eventos.create-evento');
    }

    public function store()
    {
        $this->validate([
		'evento' => 'required',
		'fecha' => 'required',
        'num_participantes' => 'required',
        ]);

        Evento::create([ 
			'evento' => $this->evento,
			'fecha' => $this->fecha,
            'num_participantes' => $this->num_participantes,
            'activo' => $this->activo
        ]);
        
        $this->resetInput();
		$this->emit('closeModal');
		session()->flash('message', 'Evento Creado correctamente.');
    }
    
}
