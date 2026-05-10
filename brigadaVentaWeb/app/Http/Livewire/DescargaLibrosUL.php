<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Libro;
use App\Models\TipoEditorial;

class DescargaLibrosUL extends Component
{
    public $search;
    public $libros;
    public $tipoEditoriales;
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    }

    public function render()
    {
        $libros = Libro::select('id','titulo','autor','imagen','libro_digital','activo')
        ->where('titulo','like','%'.$this->search.'%')
        ->get(); 
        $tipoEditoriales = TipoEditorial::all();
       return view('livewire.libros.descarga-libros',compact('libros','tipoEditoriales'));
    }
}
