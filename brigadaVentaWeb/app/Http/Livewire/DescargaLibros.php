<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Libro;
use Livewire\WithPagination;

class DescargaLibros extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $sort = 'id';
    public $direction = 'desc';
    public $filtro = 'titulo';

    public function render()
    {
        if($this->filtro == 'titulo'){
            $libros = Libro::select('libros.id','libros.titulo','libros.autor','libros.imagen','libros.libro_digital','libros.activo')
                    ->where('libros.titulo','like','%'.$this->search.'%')
                    ->orderBy($this->sort, $this->direction)
                    ->paginate(12);
        }
        if($this->filtro == 'autor'){
            $libros = Libro::select('libros.id','libros.titulo','libros.autor','libros.imagen','libros.libro_digital','libros.activo')
                    ->where('libros.autor','like','%'.$this->search.'%')
                    ->orderBy($this->sort, $this->direction)
                    ->paginate(12);
        }
        
       // return view('admin.eventos.index',compact('eventos'));
       return view('livewire.libros.descarga-libros',compact('libros'));
       // return view('livewire.libros.descarga-libros');
    }
}
