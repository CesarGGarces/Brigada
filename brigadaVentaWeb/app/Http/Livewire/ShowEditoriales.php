<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\EditorialesEvento;
use App\Models\TipoEditorial;
use App\Models\Stand;
use App\Models\Evento;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection\paginate;

class ShowEditoriales extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $search;
    public $search2;
    public $search3;
    public $sort = 'id';
    public $direction = 'desc';
    public $selected_id,$id_evento,$id_tipo_editorial,$id_stands,$nombre_editorial,$contacto,$telefono,$correo,$nombre_stand,$activo,$nuevo;
    public $editorial;
    public $evento;
    public $updateMode = false;

    protected $listeners = ['delete'];

    public function updatingSearch(){
        $this->resetPage();
    } 

    public function render()
    {
        /*$editoriales = EditorialesEvento::where('nombre_editorial','like','%'.$this->search.'%')
        ->orderBy($this->sort, $this->direction)
        //->get();
        ->paginate(10); */

         $espacios = EditorialesEvento::select(DB::raw('sum(stands.cantidad) as numero'))
        ->join('stands','editoriales_eventos.id_stands','=','stands.id')
        ->where('editoriales_eventos.id_evento',2)
        ->where('editoriales_eventos.nuevo',$this->search3)
        ->get(); 

       // $espacios = json_encode($espacios, true);

         $editoriales = EditorialesEvento::join('eventos','editoriales_eventos.id_evento','=','eventos.id')
        ->join('tipo_editorial','editoriales_eventos.id_tipo_editorial','=','tipo_editorial.id')
        ->join('stands','editoriales_eventos.id_stands','=','stands.id')
        ->where('nombre_editorial','like','%'.$this->search.'%')
        ->where('editoriales_eventos.correo','like','%'.$this->search2.'%')
        ->where('editoriales_eventos.nuevo',$this->search3)
        ->where('editoriales_eventos.id_evento',2)
        ->select('editoriales_eventos.id','eventos.evento','tipo_editorial.tipo','stands.cantidad','editoriales_eventos.nombre_editorial','editoriales_eventos.contacto','editoriales_eventos.telefono','editoriales_eventos.correo','editoriales_eventos.comp_pago','editoriales_eventos.carta_comp','editoriales_eventos.sit_fiscal')
        
        ->orderBy($this->sort, $this->direction)
        ->paginate(500); 

        if(!empty($this->id_evento)){
            $SelectStands = Stand::select(['id','detalle'])
                                    ->where('id_evento',$this->id_evento)
                                    ->get();
        }
        else{
            $SelectStands=[];
        }

        $SelectEventos = Evento::select(['id','evento'])->get();
        $SelectTipoEditoriales = TipoEditorial::select(['id','tipo'])->get();

        

        return view('livewire.editoriales.show-editoriales',compact('editoriales','SelectEventos','SelectTipoEditoriales','SelectStands','espacios'));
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
        'id_tipo_editorial' => 'required',
        'id_stands' => 'required',
        'nombre_editorial' => 'required',
        'contacto' => 'required',
        'telefono' => 'required',
        'correo' => 'required',
        'nombre_stand' => 'required',
        'activo' => 'required'

        ]);

        EditorialesEvento::create([ 
            'id_evento' => $this->id_evento,
            'id_tipo_editorial' => $this->id_tipo_editorial,
            'id_stands' => $this->id_stands,
            'nombre_editorial' => $this->nombre_editorial,
            'contacto' => $this->contacto,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'nombre_stand' => $this->nombre_stand,
            'activo' => $this->activo
        ]);
        
        $this->resetInput();
		$this->emit('closeModal');
		session()->flash('message', 'Editorial Creada correctamente.');
    }

    public function cancel()
    {
        $this->resetInput();
        $this->updateMode = false;
    }
	
    private function resetInput()
    {
        $this->nombre_editorial = null;
        $this->contacto = null;
        $this->telefono = null;
        $this->correo = null;
        $this->nombre_stand = null;
        $this->activo = null;
    }

    public function edit($id)
    {
        $record = EditorialesEvento::findOrFail($id);

        $this->selected_id = $id; 


        $this->nombre_editorial = $record->nombre_editorial;
        $this->contacto = $record->contacto;
        $this->telefono = $record->telefono;
        $this->correo = $record->correo;
        $this->nombre_stand = $record->nombre_stand;
        $this->nuevo = $record->nuevo;
		$this->id_evento=$record->id_evento;
        $this->id_tipo_editorial=$record->id_tipo_editorial;
        $this->id_stands=$record->id_stands;
        $this->updateMode = true;
    }

    public function update()
    {
        $this->validate([
        'id_evento' => 'required',
        'id_tipo_editorial' => 'required',
        'id_stands' => 'required',
        'nombre_editorial' => 'required',
        'contacto' => 'required',
        'telefono' => 'required',
        'correo' => 'required',
        'nombre_stand' => 'required',
        'activo' => 'required'
        ]);

        if ($this->selected_id) {
			$record = EditorialesEvento::find($this->selected_id);
            $record->update([ 
            'id_evento' => $this->id_evento,
            'id_tipo_editorial' => $this->id_tipo_editorial,
            'id_stands' => $this->id_stands,
            'nombre_editorial' => $this->nombre_editorial,
            'contacto' => $this->contacto,
            'telefono' => $this->telefono,
            'correo' => $this->correo,
            'nombre_stand' => $this->nombre_stand,
            'activo' => $this->activo

            ]);

            $this->resetInput();
            
            $this->updateMode = false;
			session()->flash('message', 'Editorial modificado correctamente.');
        }
    }

    public function destroy($id)
    {
        if ($id) {
            $record = EditorialesEvento::where('id', $id);
            $record->delete();
        }
    }

    public function delete(EditorialesEvento $editorial){
        $editorial->delete();
    }
}
