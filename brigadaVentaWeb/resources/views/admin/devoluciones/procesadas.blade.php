<head>

</head>

@extends('adminlte::page')

@section('title', 'Panel de Brigada')

<div class="container">

@section('content_header')

    <h1>Devolucion Procesada</h1>
@stop

@section('content')


<div id="tabs">
  <ul>
    <li><a href="#fragment-1">Resultados Generales</a></li>
    <li><a href="#fragment-2">Actualizar Inventario</a></li>
   <!-- <li><a href="#fragment-3">Three</a></li> -->
  </ul>
  <div id="fragment-1">

    <!-- -->
    <div class="row">
      <div class="col-sm-5">
            
            <div class="card card-info">
                <div class="card-header">
                  <h2 class="card-title">Resultados Generales</h2>
                </div>
              <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><label class="display-5" id="total">Venta Total: <span style="color: green;">${{number_format($total, 2, '.', ',')}} </span></label></td>
                        <td><label class="display-5" id="espra">Venta Esperada: ${{number_format($totalSalida, 2, '.', ',')}}</label></td>
                    </tr>
                    <tr>
                        <td><label class="display-5" id="lv">Libros Vendidos: <span style="color: green;">{{$libros}} </span></label></td>
                        <td><label class="display-5" id="ls">Libros Salida: {{$librosSalida}}</label></td>
                    </tr>
                    <tr>
                        <td><label class="display-5" id="des">Descuentos: <span style="color: green;">${{$descuento}} </span></label></td>
                        <td></td>
                    </tr>
                </table>
              </div>
            </div>
        
      </div>
      <div class="col-sm-7">
            <div class="accordion" id="accordionExample">
                <div class="card card-warning">
                    <div class="card-header">
                      <h2 class="card-title">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <span style="color: black;">Libros vendidos que no estan en el inventario de salida</span>
                        </button>
                    </h2>
                    </div>
                        <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                          <div class="card-body">

                          @if($faltaInvSal->count())
                          <table class="table table-striped">
                              <thead>
                                  <tr>
                                      <th class="cursor-pointer" wire:click="order('id')">
                                          #                        
                                      </th>
                                      <th>Titulo</th>
                                      <th>Piezas</th>
                                      <th>Precio Venta</th>
                                      <th>Descuento</th>
                                      <th>Estatus</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @php $x = 0;  @endphp
                                  @foreach ($faltaInvSal as $falta)
                                  <tr>
                                      <td>@php 
                                              $x = ++$x;
                                              echo $x;
                                          @endphp
                                      </td>
                                      <td>{{$falta->titulo}}</td>
                                      <td>{{$falta->piezas}}</td>
                                      <td>{{$falta->precio_venta}}</td>
                                      <td>{{$falta->descuento}}</td>

                                      @if($falta->cancelado != 1)
                                      <td style="color: green;">VENDIDO</td>
                                      @else
                                      <td style="color: red;">CANCELADO</td>
                                      @endif

                                  </tr>
                                  @endforeach
                                </tbody>
                                </table>
                                @else
                                <div class="card-body">
                                    <h3>No existe ningún registro coincidente</h3>
                                </div>

                                @endif

                            </div>
                        </div>
                </div>
                <!-- segudo --->
                <div class="card card-danger">
                    <div class="card-header">
                      <h2 class="card-title">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                            <span style="color: white;">Libros Faltantes y no fueron vendidos</span>
                        </button>
                    </h2>
                    </div>
                        <div id="collapseTwo" class="collapse " aria-labelledby="headingOne" data-parent="#accordionExample">
                          <div class="card-body">

                          @if(count($faltaTotal))
                          <table class="table table-striped">
                              <thead>
                                  <tr>
                                      <th class="cursor-pointer" wire:click="order('id')">
                                          #                        
                                      </th>
                                      <th>Titulo</th>
                                      <th>Piezas</th>
                                      <th>Precio</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @php $x = 0;  @endphp
                                  @foreach ($faltaTotal as $faltaT)
                                  <tr>
                                      <td>@php 
                                              $x = ++$x;
                                              echo $x;
                                          @endphp
                                      </td>
                                      <td>{{$faltaT->titulo}}</td>
                                      <td>{{$faltaT->piezas}}</td>
                                      <td>{{$faltaT->precio}}</td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                </table>
                                @else
                                <div class="card-body">
                                    <h3>No Existen Libros Faltantes</h3>
                                </div>

                                @endif

                            </div>
                        </div>
                </div>
                  <!-- tercero --->
                <div class="card card-secondary">
                    <div class="card-header">
                      <h2 class="card-title">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseThre" aria-expanded="true" aria-controls="collapseThre">
                            <span style="color: white;">Libros vendidos con descuento</span>
                        </button>
                    </h2>
                    </div>
                        <div id="collapseThre" class="collapse " aria-labelledby="headingOne" data-parent="#accordionExample">
                          <div class="card-body">

                          @if(count($conDescuento))
                          <table class="table table-striped">
                              <thead>
                                  <tr>
                                      <th class="cursor-pointer" wire:click="order('id')">
                                          #                        
                                      </th>
                                      <th>Titulo</th>
                                      <th>Piezas</th>
                                      <th>Precio Venta</th>
                                      <th>Descuento</th>
                                      <th>Estatus</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @php $x = 0;  @endphp
                                  @foreach ($conDescuento as $conDes)
                                  <tr>
                                      <td>@php 
                                              $x = ++$x;
                                              echo $x;
                                          @endphp
                                      </td>
                                      <td>{{$conDes->titulo}}</td>
                                      <td>{{$conDes->piezas}}</td>
                                      <td>{{$conDes->precio_venta}}</td>
                                      <td>{{$conDes->descuento}}</td>

                                      @if($conDes->cancelado != 1)
                                      <td style="color: green;">VENDIDO</td>
                                      @else
                                      <td style="color: red;">CANCELADO</td>
                                      @endif
                                  </tr>
                                  @endforeach
                                </tbody>
                                </table>
                                @else
                                <div class="card-body">
                                    <h3>No se Vendieron libros con descuento</h3>
                                </div>

                                @endif

                            </div>
                        </div>
                </div>
                  <!-- cuarto --->
                <div class="card card-dark">
                    <div class="card-header">
                      <h2 class="card-title">
                        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse4" aria-expanded="true" aria-controls="collapse4">
                            <span style="color: white;">Excedente de Libros vendidos (Se reporto menos cantidad en INV de Salida)</span>
                        </button>
                    </h2>
                    </div>
                        <div id="collapse4" class="collapse " aria-labelledby="headingOne" data-parent="#accordionExample">
                          <div class="card-body">

                          @if(count($excedentes))
                          <table class="table table-striped">
                              <thead>
                                  <tr>
                                      <th class="cursor-pointer" wire:click="order('id')">
                                          #                        
                                      </th>
                                      <th>Titulo</th>
                                      <th>Piezas</th>
                                      <th>Precio</th>
                                  </tr>
                              </thead>
                              <tbody>
                                  @php $x = 0;  @endphp
                                  @foreach ($excedentes as $excede)
                                  <tr>
                                      <td>@php 
                                              $x = ++$x;
                                              echo $x;
                                          @endphp
                                      </td>
                                      <td>{{$excede->titulo}}</td>
                                      <td>{{abs($excede->piezas)}}</td>
                                      <td>{{$excede->precio}}</td>
                                  </tr>
                                  @endforeach
                                </tbody>
                                </table>
                                @else
                                <div class="card-body">
                                    <h3>No se Vendio Excedente de libros </h3>
                                </div>

                                @endif

                            </div>
                        </div>
                </div>
            </div>
      </div>
      
    </div>

  </div>
  <div id="fragment-2">
    <div class="row">
      <div class="col-sm-5">
        <div class="card card-success">
                <div class="card-header">
                  <h2 class="card-title">Resultados Generales</h2>
                </div>
              <div class="card-body">
                @if($devProc->count())
                  <h3>Ya fue actualizada la información</h3>
                  <table class="table table-borderless">
                      <tr>
                          <td><label class="display-5" id="total">Venta Total: <span style="color: green;">${{number_format($devProc[0]->monto_total, 2, '.', ',')}} </span></label></td>
                          <td></td>
                      </tr>
                      <tr>
                          <td><label class="display-5" id="total">Libros Vendidos: <span style="color: green;">{{$devProc[0]->piezas}} </span></label></td>
                          <td></td>
                      </tr>
                  </table>
                @else
                  <table class="table table-borderless">
                      <tr>
                          <td><label class="display-5" id="total">Venta Total: <span style="color: green;">${{number_format($total, 2, '.', ',')}} </span></label></td>
                          <td></td>
                      </tr>
                      <tr>
                          <td><label class="display-5" id="total">Libros que se actualizaran: <span style="color: green;">{{$libros}} </span></label></td>
                          <td></td>
                      </tr>
                  </table>
                  <button type="button" id="btn_actualiza" class="btn btn-info" onclick="actualizaInv({{$eventoId}},{{$total}})" ><i class="fa fa-cogs"></i>
                    Actualizar Inventario
                  </button>

                @endif
              </div>
        </div>
      </div>
      <div class="col-sm-5">
        
      </div>
    </div>
  </div>
 <!-- <div id="fragment-3">
    Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat.
  </div> -->
</div>



    
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
   

@stop

@section('js')

    <script src="/vendor/jquery/jquery.js"></script>
    <script src="/vendor/jquery/jquery.min.js"></script>

    <script src="/vendor/sweetalert2/sweetalert2.min.js"></script>

<link rel="stylesheet" href="/vendor/sweetalert2/sweetalert2.min.css">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.2/themes/base/jquery-ui.css">


  <script src="https://code.jquery.com/ui/1.14.2/jquery-ui.js"></script>

<script>    
    $(document).ready(function(){
        
        $( function() {
          $( "#tabs" ).tabs();
        } );

        $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
    }); 

    function actualizaInv(idEvento,total){
        Swal.fire({
            title: 'Estas seguro que deceas actualizar el Inventario General?',
            text: "No podras revertir en cambio!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Si, Actualizar!'
        }).then((result) => {
            if (result.isConfirmed) {
               
                    $.ajax({
                        url: "{{ route('update.inventario') }}", // URL generada por Laravel
                        type: "GET",
                        data: {
                            evento: idEvento, // Datos que envías al controlador
                            monto: total
                        },
                        success: function(response) {
                            // Ejecución de SweetAlert2 tras una respuesta exitosa
                            Swal.fire({
                                title: '¡Éxito!',
                                text: 'Libros Actualizados: '+ response.actualizados,
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Acción opcional tras cerrar la alerta, como redireccionar
                                     window.location.reload(); 
                                }
                            });

                        },
                        error: function(xhr) {
                            console.error("Error detectado:", xhr.responseText);
                        }
                    });
                //});
            }
        })
    }
</script>

@stop

</div>