
<div>
    <!-- Modal crear nuevo -->
    <div wire:ignore.self class="modal fade" id="createDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="createDataModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDataModalLabel">Crear Nuevo Evento</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <div class="form-group">
                    <label for="evento"></label>
                    <input wire:model.defer="evento" type="text" class="form-control" id="evento" placeholder="Evento">@error('evento') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <!-- <div class="form-group input-append date">
                <label for="fecha"></label>
                <input wire:model.lazy="fecha" type="text" class="form-control datepicker" data-provide="datepicker" data-date-format="yyyy-mm-dd" id="fecha" placeholder="Fecha">@error('fecha') <span class="error text-danger">{{ $message }}</span> @enderror
                </div> -->
                <div class="form-group">
                {{-- Minimal --}}
                @php
                    $config = ['format' => 'YYYY-MM-DD'];
                @endphp
                <x-adminlte-input-date wire:model="fecha"  name="fecha" :config="$config" onchange="this.dispatchEvent(new InputEvent('input'))" placeholder="Elige fecha...">
                
                </x-adminlte-input-date>
                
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
                <h5 class="modal-title" id="editDataModalLabel">Editar Evento</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <input type="hidden" wire:model="selected_id">
                <div class="form-group">
                    <label for="evento"></label>
                    <input wire:model="evento" type="text" class="form-control" id="evento" placeholder="Evento">@error('evento') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <!-- <div class="form-group input-append date">
                <label for="fecha"></label>
                <input wire:model.lazy="fecha" type="text" class="form-control datepicker" data-provide="datepicker" data-date-format="yyyy-mm-dd" id="fecha" placeholder="Fecha">@error('fecha') <span class="error text-danger">{{ $message }}</span> @enderror
                </div> -->
                <div class="form-group">
                {{-- Minimal --}}
                @php
                    $config = ['format' => 'YYYY-MM-DD'];
                @endphp
                <x-adminlte-input-date wire:model="fecha"  name="fecha" :config="$config" onchange="this.dispatchEvent(new InputEvent('input'))" placeholder="Elige fecha...">
                
                </x-adminlte-input-date>
                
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
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Evento">
        </div>
        <div class="col-md-4">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Crear nuevo evento
            </button>

        </div>

    </div>
    
    <div class="card">
        <div class="card-body">
            @if($eventos->count())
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
                        <th class="cursor-pointer" wire:click="order('fecha')">
                            Fecha
                            @if($sort == 'fecha')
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
                    @foreach ($eventos as $evento)
                    <tr>
                        <td>{{$evento->id}}</td>
                        <td>{{$evento->evento}}</td>
                        <td>{{$evento->fecha}}</td>
                        <td>{{$evento->activo}}</td>
                        <td with="10px">
                            <a data-toggle="modal" data-target="#editeDataModal" class="btn btn-primary btn-sm" wire:click="edit({{$evento->id}})"><i class="fa fa-edit"></i>Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger btn-sm" wire:click="$emit('deleteEvento',{{$evento->id}})"><i class="fa fa-trash"></i> Eliminar </a>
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
                {{$eventos->links()}}
            </div>

        </div>
        
    </div>
    <script>
    livewire.on('deleteEvento',eventoId =>{
        Swal.fire({
            title: 'Estas seguro de eliminar el registro',
            text: "No podras revertir la eliminación!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Eliminalo!'
        }).then((result) => {
            if (result.isConfirmed) {

                livewire.emitTo('show-eventos','delete',eventoId);

                Swal.fire(
                    'Eliminado',
                    'tu registro fue eliminado.',
                    'success'
                )
            }
        })
    });

    $(document).ready(function () {
        $('#example').DataTable();
    });

</script>

</div>





