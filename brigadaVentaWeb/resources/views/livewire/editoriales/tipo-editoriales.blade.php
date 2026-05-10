<div>
<div wire:ignore.self class="modal fade" id="createDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="createDataModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDataModalLabel">Registrar Nuevo Tipo Editorial</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <div class="form-group">
                    <label for="tipo"></label>
                    <input wire:model.defer="tipo" type="text" class="form-control" id="tipo" placeholder="Tipo de Editorial">@error('nombre_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" wire:model="activo" type="checkbox" id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                ¿Esta Activo?
                            </label>
                    </div>
                </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" wire:click="cancel()" class="btn btn-secondary close-btn" data-dismiss="modal">Cerrar</button>
                <button type="button" wire:click="store" class="btn btn-primary close-modal" data-dismiss="modal">Guardar</button>
            </div>


        </div>
        </div>
    </div>

    <!-- Modal editar -->
    <div wire:ignore.self class="modal fade" id="editeDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="editDataModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDataModalLabel">Editar Tipo Editorial</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <input type="hidden" wire:model="selected_id">
                <div class="form-group">
                    <label for="tipo"></label>
                    <input wire:model.defer="tipo" type="text" class="form-control" id="tipo" placeholder="Tipo de Editorial">@error('nombre_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                

                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" wire:model="activo" type="checkbox" id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                ¿Esta Activo?
                            </label>
                    </div>
                </div>
                </form>
                
            </div>

            <div class="modal-footer">
                <button type="button" wire:click="cancel()" class="btn btn-secondary close-btn" data-dismiss="modal">Cerrar</button>
                <button type="button" wire:click="update" class="btn btn-primary close-modal" data-dismiss="modal">Guardar</button>
            </div>


        </div>
    </div>
    </div>


    <div class="form-group row">
        <div class="col-md-4">
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar tipo ">
        </div>
        <div class="col-md-4">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Crear nuevo tipo editorial
            </button>

        </div>

    </div>
    
    <div class="card">
        <div class="card-body">
            @if($tipoEditoriales->count())
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="cursor-pointer" wire:click="order('id')">
                            Id
                            @if($sort == 'id')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif                         
                        </th>
                        <th class="cursor-pointer" wire:click="order('tipo')">
                            Editorial
                            @if($sort == 'tipo')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th>Activo</th>
                        <th colspan="2"></th>
                    </tr>
                </thead>
                <tbody>
                @php $x = 0;  @endphp
                    @foreach ($tipoEditoriales as $tipoEditorial)
                    <tr>
                        <td>@php 
                                $x = ++$x;
                                echo $x;
                            @endphp
                        </td>
                        <td>{{$tipoEditorial->tipo}}</td>
                        <td>{{$tipoEditorial->activo}}</td>
                        <td with="10px">
                            <a data-toggle="modal" data-target="#editeDataModal" class="btn btn-primary btn-sm" wire:click="edit({{$tipoEditorial->id}})"><i class="fa fa-edit"></i>Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger btn-sm" wire:click="$emit('deleteEditorial',{{$tipoEditorial->id}})"><i class="fa fa-trash"></i> Eliminar </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="card-body">
                <h3>No existe ningún registro coincidente</h3>
            </div>

            @endif

            <div>
                {{$tipoEditoriales->links()}}
            </div>

        </div>
        
    </div>
    <script>
    livewire.on('deleteEditorial',editorialId =>{
        Swal.fire({
            title: '¿Estas seguro de eliminar el registro?',
            text: "No podras revertir la eliminación!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Eliminalo!'
        }).then((result) => {
            if (result.isConfirmed) {

                livewire.emitTo('tipo-editorial','delete',editorialId);

                Swal.fire(
                    'Eliminado!',
                    'tu registro fue eliminado.',
                    'success'
                )
            }
        })
    });

</script>
</div>
