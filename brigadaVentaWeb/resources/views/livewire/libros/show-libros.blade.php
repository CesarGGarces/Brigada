
<div>
    <!-- Modal crear nuevo -->
    <div wire:ignore.self class="modal fade" id="createDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="createDataModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDataModalLabel">Agregar Nuevo Libro</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <div class="form-group">
                    <label for="titulo"></label>
                    <input wire:model.defer="titulo" type="text" class="form-control" id="titulo" placeholder="Titulo">@error('titulo') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="autor"></label>
                    <input wire:model.defer="autor" type="text" class="form-control" id="autor" placeholder="Autor">@error('autor') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="precio"></label>
                    <input wire:model.defer="precio" type="text" class="form-control" id="precio" placeholder="Precio">@error('precio') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="codigo_barras"></label>
                    <input wire:model.defer="codigo_barras" type="text" class="form-control" id="codigo_barras" placeholder="Codigo Barras">@error('codigo_barras') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="num_existencia"></label>
                    <input wire:model.defer="num_existencia" type="text" class="form-control" id="num_existencia" placeholder="Cantidad">@error('num_existencia') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <select class="form-control" wire:model.defer="codigo_interno">
                        <option>Selecciona Codigo Interno</option>
                        <option value="PLL">PLL</option>
                        <option value="VALE">VALE</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <div class="form-check">
                        <input class="form-check-input" wire:model.defer="activo" type="checkbox" id="gridCheck1">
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
                <h5 class="modal-title" id="editDataModalLabel">Editar Libro</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <input type="hidden" wire:model="selected_id">
                
                <div class="form-group">
                    <label for="titulo"></label>
                    <input wire:model="titulo" type="text" class="form-control" id="titulo" placeholder="Titulo">@error('titulo') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="autor"></label>
                    <input wire:model="autor" type="text" class="form-control" id="autor" placeholder="Autor">@error('autor') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="precio"></label>
                    <input wire:model="precio" type="text" class="form-control" id="precio" placeholder="Precio">@error('precio') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="codigo_barras"></label>
                    <input wire:model="codigo_barras" type="text" class="form-control" id="codigo_barras" placeholder="Codigo Barras">@error('codigo_barras') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="num_existencia"></label>
                    <input wire:model="num_existencia" type="text" class="form-control" id="num_existencia" placeholder="Cantidad">@error('num_existencia') <span class="error text-danger">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <select class="form-control" wire:model="codigo_interno">
                        <option>Selecciona Codigo Interno</option>
                        <option value="PLL">PLL</option>
                        <option value="VALE">VALE</option>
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
        <div class="col-md-4">
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Libro">
        </div>
        <div class="col-md-4">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Agregar nuevo libro
            </button>

        </div>

    </div>
    
    <div class="card">
        <div class="card-body">
            @if($libros->count())
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="cursor-pointer" wire:click="order('id')">
                            #                        
                        </th>
                        <th class="cursor-pointer" wire:click="order('titulo')">
                            Titulo
                            @if($sort == 'titulo')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th class="cursor-pointer" wire:click="order('autor')">
                            Autor
                            @if($sort == 'autor')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th>Precio</th>
                        <th>Existencia</th>
                        <th>Cod Int</th>
                        <th>Cpd Barr</th>
                        <th>Activo</th>
                        <th colspan="2"></th>
                    </tr>
                </thead>
                <tbody>
                    @php $x = 0;  @endphp
                    @foreach ($libros as $libro)
                    <tr>
                        <td>@php 
                                $x = ++$x;
                                echo $x;
                            @endphp
                        </td>
                        <td>{{$libro->titulo}}</td>
                        <td>{{$libro->autor}}</td>
                        <td>{{$libro->precio}}</td>
                        <td>{{$libro->num_existencia}}</td>
                        <td>{{$libro->codigo_interno}}</td>
                        <td>{{$libro->codigo_barras}}</td>
                        <td>{{$libro->activo}}</td>
                        <td with="10px">
                            <a data-toggle="modal" data-target="#editeDataModal" class="btn btn-primary btn-sm" wire:click="edit({{$libro->id}})"><i class="fa fa-edit"></i>Editar</a>
                        </td>
                        <td>
                            <a class="btn btn-danger btn-sm" wire:click="$emit('deleteLibro',{{$libro->id}})"><i class="fa fa-trash"></i> Eliminar </a>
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
                {{$libros->links()}}
            </div>

        </div>
        
    </div>
    <script src="/vendor/jquery/jquery.js"></script>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/vendor/onScan/onscan.js"></script>
    <script src="/vendor/onScan/onscan.min.js"></script>

    <script src="/vendor/sweetalert2/sweetalert2.min.js"></script>

<link rel="stylesheet" href="/vendor/sweetalert2/sweetalert2.min.css">

    <script>
    livewire.on('deleteLibro',libroId =>{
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
               // alert(libroId);
                livewire.emitTo('show-libros','delete',libroId);

                Swal.fire(
                    'Eliminado',
                    'tu registro fue eliminado.',
                    'success'
                )
            }
        })
    });


   /* onScan.attachTo(document, {
    suffixKeyCodes: [13], // enter-key expected at the end of a scan
    onScan: function(sCode) { // Alternative to document.addEventListener('scan')
      //alert('codigo: '+ sCode);
      $('#codigo_barras').val(sCode);
      $( "#codigo_barras" ).prop( "disabled", true );
      $('#gridCheck1').prop('checked', true);
      
      var miModalJS = new bootstrap.Modal(document.getElementById('createDataModal'));

        // Lo muestras cuando necesites
        miModalJS.show();
        
    },
    onScanError: function(e){
      console.log(e);
    }
    
  });
*/
  window.livewire.on('scan-found', Titulo => {
    swal.fire({
      title: 'Ya Existe',
      icon: "error",
      html: `<div>
                <p style="color:red;"> <h3>Este codigo de libro ya existe con el Titulo:"`+Titulo+`"</h3></p>
      </div>
  `,
      type: 'warning',
      showCancelButton: true,
     // confirmButtonText: "Aseptar",
      cancelButtonText: "Cerrar",
    }).then(function(result){
    if(result.value){
     // alert(titulo)
      swal.cloce()
    }

    });
        });
</script>

</div>





