<div>
    <!-- Modal crear nuevo -->
    <div wire:ignore.self class="modal fade" id="createDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="createDataModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDataModalLabel">Registrar Nueva Editorial</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <div class="form-group">
                    <label for="detalle"></label>
                    <input wire:model.defer="detalle" type="text" class="form-control" id="detalle" placeholder="Stand">@error('detalle') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <select class="form-control" wire:model="id_evento">
                        <option>Selecciona Evento</option>
                        @foreach($SelectEventos as $SelectEvento)
                        <option value="{{$SelectEvento->id}}">{{$SelectEvento->evento}}</option>
                        @endforeach
                    </select>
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
                <h5 class="modal-title" id="editDataModalLabel">Editar Editorial</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				
                <input type="hidden" wire:model="selected_id">
                <div class="form-group">
                    <label for="detalle"></label>
                    <input wire:model.defer="detalle" type="text" class="form-control" id="detalle" placeholder="Stand">@error('detalle') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                
                <div class="form-group">
                    <select class="form-control" wire:model="id_evento">
                        <option>Selecciona Evento</option>
                        @foreach($SelectEventos as $SelectEvento)
                        <option value="{{$SelectEvento->id}}">{{$SelectEvento->evento}}</option>
                        @endforeach
                    </select>
                </div>
                

                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" wire:model="activo" type="checkbox" id="gridCheck1">
                            <label class="form-check-label" for="gridCheck1">
                                ¿Esta Activo?
                            </label>
                    </div>
                </div>
                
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
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Stand">
        </div>
        <div class="col-md-4">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Crear nuevo Stand
            </button>

        </div>

    </div>
    
    <div class="card">
        <div class="card-body">
            @if($stands->count())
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
                        
                        <th class="cursor-pointer" wire:click="order('evento')">
                        Evento
                            @if($sort == 'evento')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th class="cursor-pointer" wire:click="order('detalle')">
                        Stands
                            @if($sort == 'detalle')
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
                    @foreach ($stands as $stand)
                    <tr>
                        <td>@php 
                                $x = ++$x;
                                echo $x;
                            @endphp
                        </td>
                        <td>{{$stand->evento}}</td>
                        <td>{{$stand->detalle}}</td>
                        <td>{{$stand->activo}}</td>
                        <td with="10px">
                            <a data-toggle="modal" data-target="#editeDataModal" class="btn btn-primary btn-sm" wire:click="edit({{$stand->id}})"><i class="fa fa-edit"></i>Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger btn-sm" wire:click="$emit('deleteStand',{{$stand->id}})"><i class="fa fa-trash"></i> Eliminar </a>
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
                {{$stands->links()}}
            </div>

        </div>
        
    </div>
    <script>
    livewire.on('deleteStand',standId =>{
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

                livewire.emitTo('show-stands','delete',standId);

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







