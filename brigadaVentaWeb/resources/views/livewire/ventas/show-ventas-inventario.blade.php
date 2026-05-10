<div>

    <div class="form-group row">
        <div class="col-md-2">
            
            <select class="form-control" wire:model="search3">
                        <option>Selecciona Evento</option>
                        @foreach($SelectEventos as $SelectEvento)
                        <option value="{{$SelectEvento->id}}">{{$SelectEvento->evento}}</option>
                        @endforeach
            </select>
        </div>

        

        <div class="col-md-2">
            <a class='btn btn-success' id="btnExcel" href='' >
                <i class='fa fa-file-excel'></i>&nbsp;Exportar a Excel
            </a>
        </div>

        

    </div>
    
    <div class="card">
        <div class="card-body" id="dvData">
            @if($ventas->count())
            <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th class="cursor-pointer" wire:click="order('folio')">
                            Folio
                            @if($sort == 'folio')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif                         
                        </th>
                        <th class="cursor-pointer" wire:click="order('name')">
                            Feria
                            @if($sort == 'name')
                                @if($direction == 'asc')
                                    <i class = "fas fa-sort-alpha-up float-right mt-1"></i>
                                @else
                                    <i class = "fas fa-sort-alpha-down float-right mt-1"></i>
                                @endif
                            @else
                                <i class = "fas fa-sort float-right mt-1"></i>
                            @endif
                        </th>
                        <th>Usuario</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventas as $venta)
                    <tr>
                        <td>{{$venta->folio}}</td>
                        <td>{{$venta->evento}}</td>
                        <td>{{$venta->name}}</td>
                        <td>{{$venta->fecha}}</td>
                        <td>{{$venta->total}}</td>
                        <td>
                            
                        <button  wire:click="getDetalle({{$venta->id}})" class="btn btn-info mbmobile">
                            <i class="fas fa-search">Detalle</i>
                        </button>
                        <button wire:click="CancelarVenta('{{$venta->id}}')" class="btn btn-danger mbmobile">
                            <i class="fas fa-ban">Cancelar</i>
                        </button>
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
                {{$ventas->links()}}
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

    window.livewire.on('get-detalle', libroDet => {

         // 2. Generar el HTML de la tabla
        let tablaHtml = `
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Precio</th>
                        <th>Piezas</th>
                        <th>estatus</th>
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
        `;

        // Llenar filas de la tabla
        libroDet.forEach(det => {
            tablaHtml += `
                <tr>
                    <td>${det.titulo}</td>
                    <td>${det.precio_venta}</td>
                    <td>${det.piezas}</td>`;
                    if(Number(det.cancelado) != 0){
                        tablaHtml += `<td style="color: red;">CANCELADO</td>
                                    <td>
                                    <button value="${det.id}" class="btn btn-success mbmobile btn_actDet">
                                        <i class="fas fa-check">Activar</i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    } 
                    else{
                        tablaHtml += `<td style="color: green;">VENDIDO</td>
                                    <td>
                                    <button value="${det.id}"  class="btn btn-danger mbmobile btn_canDet">
                                        <i class="fas fa-ban">Cancelar</i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    }
        });

        tablaHtml += `</tbody></table>`;

        Swal.fire({
            title: 'Detalle de venta',
            html: tablaHtml,
            width: '800px', // Ajustar ancho para que quepa la tabla
            showCloseButton: true,
            showConfirmButton: true,
            focusConfirm: false,
            confirmButtonText: 'Aceptar',
            showConfirmButton: false,

            didOpen: () => {
            const popup = Swal.getPopup();
            const popup2 = Swal.getPopup();

            // Escuchar boton cancelar
            popup.querySelectorAll('.btn_canDet').forEach(boton => {
              boton.addEventListener('click', (e) => {
                // 1. Obtener el atributo 'value' 
                const idDetalle = e.currentTarget.value; 

                livewire.emitTo('show-ventas-inventario','cancelartDetalle',idDetalle);
                Swal.close();
              });
            });

            // Escuchar boton activar
            popup2.querySelectorAll('.btn_actDet').forEach(boton => {
              boton.addEventListener('click', (e) => {
                // 1. Obtener el atributo 'value' 
                const idDetalle = e.currentTarget.value; 

                livewire.emitTo('show-ventas-inventario','activarDetalle',idDetalle);
                Swal.close();
              });
            }); 

          }

        });
    });



   //$(document).ready(function() {
   //$(document).on('click', 'btn_canDet', function() {
   //    alert($(this).attr('data-param'));
   //}); 
   //});
   //$(document).ready(function() {
   //    $("#btn_canDet").on("click", function() {
   //        swal.cloce();
   //        alert("entro");
   //        //var idDetalle = $('#btn_canDet').attr('data-param');
   //        //alert(idDetalle);
   //        //livewire.emitTo('show-ventas-inventario','cancelartDetalle',idDetalle);
   //    });
   //});


</script>

</div>






