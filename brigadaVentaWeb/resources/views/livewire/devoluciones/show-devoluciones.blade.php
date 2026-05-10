<div>
<style>   </style>
<div>
    <!-- Modal crear nuevo -->
    <div wire:ignore.self class="modal fade" id="createDataModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="createDataModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createDataModalLabel">Agregar Libro Por Nombre</h5>
                <button type="button" wire:click="cancel()" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true close-btn">×</span>
                </button>
            </div>
           <div class="modal-body">
				<form>
                <div class="form-group">
                    <label for="titulo"></label>
                    <input wire:model='search2' wire:keyup='searchLibro' type="text" class="form-control" placeholder="Buscar por Titulo">
                        @if($showlist2)
                            <ul class="dropdown-menu show" style="position: static;">
                                @if(!empty($results))
                                    @foreach($results as $result)
                                        <li class="dropdown-item" wire:click='getLibro({{ $result->id }})'>{{ $result->titulo }}</li>
                                    @endforeach
                                @endif
                            </ul>
                        @endif
                </div>
                <div class="form-group">
                    <label id="titulo_s"></label>
                    <input id="id_s" style="display: none;" type="text">
                    </div>
                <div class="form-group">
                    <label id="feria_s" style="display: none;">Feria: {{$eventos->evento}}</label>
                </div>
                

            <div class="modal-footer">
                <button type="button" wire:click="cancel()" class="btn btn-secondary close-btn" data-dismiss="modal">Cerrar</button>
                <button type="button" style="display: none;" id="btn_g" onclick="Confirm('¿Confirmas Guardar este Libro a la feria?')" class="btn btn-primary close-modal" data-dismiss="modal">Guardar</button>
            </div>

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
                    <label for="piezas">Numero de piezas</label>
                    <input wire:model="piezas" type="text" class="form-control" id="piezas" placeholder="Cantidad">@error('piezas') <span class="error text-danger">{{ $message }}</span> @enderror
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
            <input class="form-control " wire:model="search" type="text" placeholder="Buscar Libro">
        </div>
        <div class="col-md-2">
        
            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#createDataModal">
                Agregar nuevo libro
            </button>

        </div>
        <div class="col-md-5">
        <h2>Feria: <b>"{{$eventos->evento}}"</b>"<h2>
        </div>
        <div class="col-md-2">
        
            <button type="button" class="btn btn-primary" onclick="window.location.href='/admin/dev_procesadas/{{$eventos->id}}';" ><i class="fa fa-cogs"></i>
                Procesar Devolución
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
                        <th>Piezas</th>
                        <th>Cod Int</th>
                        <th>Cod Barr</th>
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
                        <td>{{$libro->piezas}}</td>
                        <td>{{$libro->codigo_interno}}</td>
                        <td>{{$libro->codigo_barras}}</td>
                        <td>{{$libro->evento}}</td>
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
                <h3>No existe ningún libro cargado para esta feria</h3>
            </div>

            @endif

            <div>
                {{$libros->links()}}
            </div>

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
   // $(document).ready(function(){

        onScan.attachTo(document, {
    suffixKeyCodes: [13], // enter-key expected at the end of a scan
    onScan: function(sCode) { // Alternative to document.addEventListener('scan')
      //alert('codigo: '+ sCode);
      window.livewire.emit('scan-cargar',sCode)
        
    },
    onScanError: function(e){
      console.log(e);
    }
    
  });

  window.livewire.on('libro-ok', (id,titulo) => {
    $("#titulo_s").text(titulo);
    $("#id_s").val(id);
    $("#feria_s").show();
    $("#btn_g").show();
  });

  function Confirm(txt){

    swal.fire({
      title: 'CONFIRMAR',
      text: txt,
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: "Aseptar",
      cancelButtonText: "Cerrar",
    }).then(function(result){
      if(result.value){
        var id_save=$("#id_s").val();
        var evetoId ="{{$eventos->id}}";
        var res = window.livewire.emit('save_manual',id_save,evetoId)
       // alert(res)
        swal.cloce()
      }

    });
}

  window.livewire.on('scan-cargar', Code => {
    swal.fire({
           title: '¿Que cantidad de libros quieres agregar?',
           html: `<div>
                <div class="form-group">
                    <label>Cantidad</label>
                    <input  type="number" class="form-control" id="n_piezas" placeholder="Cantidad" value="1">
                </div>
            

             </div>
         `,
           type: 'warning',
           showCancelButton: true,
           confirmButtonText: "Aseptar",
           cancelButtonText: "Cerrar",
         }).then(function(result){
           if(result.value){
            var piezas =$("#n_piezas").val();
            var evetoId ="{{$eventos->id}}";
            
            window.livewire.emit('scan-code',Code,evetoId,piezas)
            swal.cloce()
           }
       
         });
  });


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

                livewire.emitTo('show-devoluciones','delete',libroId);

                Swal.fire(
                    'Eliminado',
                    'tu registro fue eliminado.',
                    'success'
                )
            }
        })
    });

    window.livewire.on('scan-notfound', Code => {
    swal.fire({
      title: 'No encontrado',
      icon: "error",
      html: `<div>
                <p style="color:red;"> <h3>Primero egregalo al inventario General</h3></p>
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


    $(document).ready(function () {
        $('#example').DataTable();
    });

//});



</script>







