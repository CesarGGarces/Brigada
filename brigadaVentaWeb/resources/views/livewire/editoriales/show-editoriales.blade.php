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
				
                <div class="form-group">
                    <label for="nombre_editorial"></label>
                    <input wire:model.defer="nombre_editorial" type="text" class="form-control" id="nombre_editorial" placeholder="Nombre de Editorial">@error('nombre_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="contacto"></label>
                    <input wire:model.defer="contacto" type="text" class="form-control" id="contacto" placeholder="Contacto">@error('contacto') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="telefono"></label>
                    <input wire:model.defer="telefono" type="text" class="form-control" id="telefono" placeholder="Telefono">@error('telefono') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="correo"></label>
                    <input wire:model.defer="correo" type="text" class="form-control" id="correo" placeholder="Correo">@error('correo') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="nombre_stand"></label>
                    <input wire:model.defer="nombre_stand" type="text" class="form-control" id="nombre_stand" placeholder="Nombre del Stand">@error('nombre_stand') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <select class="form-control" wire:model="id_tipo_editorial">
                        <option>Selecciona Tipo de Editorial</option>
                        @foreach($SelectTipoEditoriales as $SelectTipoEditorial)
                        <option value="{{$SelectTipoEditorial->id}}">{{$SelectTipoEditorial->tipo}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <select class="form-control" wire:model="id_evento">
                        <option>Selecciona Evento</option>
                        @foreach($SelectEventos as $SelectEvento)
                        <option value="{{$SelectEvento->id}}">{{$SelectEvento->evento}}</option>
                        @endforeach
                    </select>
                </div>
                
                 @if(!is_null($id_evento))
                <div class="form-group">
                    <select class="form-control" wire:model="id_stands">
                        <option>Selecciona Stands</option>
                         @foreach($SelectStands as $SelectStand)
                        <option value="{{$SelectStand->id}}">{{$SelectStand->detalle}}</option>
                         @endforeach 
                    </select>
                </div>
                 @endif 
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
				<form>
                <input type="hidden" wire:model="selected_id">
                <div class="form-group">
                    <label for="nombre_editorial"></label>
                    <input wire:model.defer="nombre_editorial" type="text" class="form-control" id="nombre_editorial" placeholder="Nombre de Editorial">@error('nombre_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="contacto"></label>
                    <input wire:model.defer="contacto" type="text" class="form-control" id="contacto" placeholder="Contacto">@error('contacto') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="telefono"></label>
                    <input wire:model.defer="telefono" type="text" class="form-control" id="telefono" placeholder="Telefono">@error('telefono') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="correo"></label>
                    <input wire:model.defer="correo" type="text" class="form-control" id="correo" placeholder="Correo">@error('correo') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="nombre_stand"></label>
                    <input wire:model.defer="nombre_stand" type="text" class="form-control" id="nombre_stand" placeholder="Nombre del Stand">@error('nombre_stand') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <select class="form-control" wire:model="id_tipo_editorial">
                        <option>Selecciona Tipo de Editorial</option>
                        @foreach($SelectTipoEditoriales as $SelectTipoEditorial)
                        <option value="{{$SelectTipoEditorial->id}}">{{$SelectTipoEditorial->tipo}}</option>
                        @endforeach
                    </select>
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
                    <select class="form-control" wire:model="id_stands">
                        <option>Selecciona Stands</option>
                         @foreach($SelectStands as $SelectStand)
                        <option value="{{$SelectStand->id}}">{{$SelectStand->detalle}}</option>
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
                <button type="button" wire:click="update" class="btn btn-primary close-modal" data-dismiss="modal">Guardar</button>
            </div>


        </div>
    </div>
    </div>


    <div class="form-group row">
        <div class="col-md-2">
            <select class="form-control" wire:model="search3">
                <option value="">Selecciona una opción</option>
                <option value="0">Con registro anterior</option>
                <option value="1">Con registro nuevo</option>
            </select>
        </div>
        <div class="col-md-2">
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Nombre">
        </div>
        <div class="col-md-2">
            <input class="form-control " wire:model="search2" type="text" placeholder="Buscar por correo">
        </div>
        
       <div class="">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Crear nuevo
            </button> 

        </div>
        <div class="col-md-2">
            <a class='btn btn-success' id="btnExcel" href='' >
                <i class='fa fa-file-excel'></i>&nbsp;Exportar a Excel
            </a>
        </div>
        <div class="card border-info col-md-2">
            <div class="card-body text-info">
            Total de Stands : <b>{{$espacios[0]->numero}}</b>
            </div>
        </div>
        

    </div>
    
    <div class="card">
        <div class="card-body" id="dvData">
            @if($editoriales->count())
            <div class="table-responsive">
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
                        <th class="cursor-pointer" wire:click="order('nombre_editorial')">
                            Editorial
                            @if($sort == 'nombre_editorial')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        
                        <th class="cursor-pointer" wire:click="order('id_tipo_editorial')">
                        Tipo
                            @if($sort == 'id_tipo_editorial')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th width="100px" class="cursor-pointer" wire:click="order('id_stands')">
                        Stands
                            @if($sort == 'id_stands')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                       
                        <th>Contacto</th>
                        <th>Telefono</th>
                        <th>correo</th>
                        <th>Documentos</th>
                        <th colspan="2"></th>
                    </tr>
                </thead>
                <tbody>
                @php $x = 0;  @endphp
                    @foreach ($editoriales as $editorial)
                    <tr>
                        <td>@php 
                                $x = ++$x;
                                echo $x;
                            @endphp
                        </td>
                        <td>{{$editorial->nombre_editorial}}</td>
                       
                        <td>{{$editorial->tipo}}</td>
                        <td>{{$editorial->cantidad}}</td>
                        <td>{{$editorial->contacto}}</td>
                        <td>{{$editorial->telefono}}</td>
                        <td>{{$editorial->correo}}</td>
                        <td>
                            <ul>
                            @if(!is_null($editorial->comp_pago) && strlen($editorial->comp_pago) > 3)
                                <li><a href="../storage/{{$editorial->comp_pago}}"> Pago </a></li>
                            @endif
                            @if(!is_null($editorial->carta_comp))
                                <li><a href="../storage/{{$editorial->carta_comp}}">Carta comp. </a></li>
                            @endif
                            @if(!is_null($editorial->sit_fiscal))
                                <li><a href="../storage/{{$editorial->sit_fiscal}}">Fiscal </a></li>
                            @endif
                            </ul>
                        </td>
                        <td with="10px">
                            <a data-toggle="modal" data-target="#editeDataModal" class="btn btn-primary btn-sm" wire:click="edit({{$editorial->id}})"><i class="fa fa-edit"></i>Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger btn-sm" wire:click="$emit('deleteEditorial',{{$editorial->id}})"><i class="fa fa-trash"></i> Eliminar </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            @else
            <div class="card-body">
                <h3>Sin datos para mostrar</h3>
            </div>

            @endif

            <div>
                {{$editoriales->links()}}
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

                livewire.emitTo('show-editoriales','delete',editorialId);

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






