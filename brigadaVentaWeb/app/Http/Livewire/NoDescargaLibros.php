<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Libro;
use Livewire\WithPagination;

class NoDescargaLibros extends Component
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

        $libros = Libro::select('libros.id','libros.titulo','libros.autor','libros.imagen','libros.libro_digital','libros.activo')
        ->where('libros.titulo','like','%'.$this->search.'%')
        ->get();
       // return view('admin.eventos.index',compact('eventos'));
       return view('livewire.libros.descarga-libros',compact('libros'));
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
	
    private function resetInput()
    {
        
        $this->tipo = null;
        $this->activo = null;
    }

    

}
