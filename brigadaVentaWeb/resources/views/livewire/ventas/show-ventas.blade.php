<div>
<style>   </style>

    

<div class="form-row">
<!--
<div class="form-group col-md-2">
<div class="info-box ">
  <span class="info-box-icon bg-success"><i class="fas fa-book"></i></span>
  <div class="info-box-content">
    <span class="info-box-text">Total de Libros</span>
    <span class="info-box-number">308</span>
  </div>
</div>
</div>
-->
<div class="form-group col-md-2">
<div class="info-box">
  <span class="info-box-icon bg-info"><i class="fas fa-book"></i></span>
  <div class="info-box-content">
    <span class="info-box-text">Libros Vendidos</span>
    <span class="info-box-number">{{$librosVendidos[0]->piezas}}</span>
  </div>
</div>
</div>
<div class="form-group col-md-2">
<div class="info-box ">
  <span class="info-box-icon bg-success"><i class="fas fa-shopping-cart"></i></span>
  <div class="info-box-content">
    <span class="info-box-text">Libros en Carrito</span>
    <span class="info-box-number">{{$itemsQuantity}} </span>
  </div>
</div>
</div>
<div class="form-group col-md-2">
</div>
<div class="form-group col-md-3">
<input wire:model='search' wire:keyup='searchLibro' type="text" class="form-control" placeholder="Buscar por Titulo">
            @if($showlist)
                <ul class="dropdown-menu show" style="position: static;">
                    @if(!empty($results))
                        @foreach($results as $result)
                            <li class="dropdown-item" wire:click='getLibro({{ $result->id }})'>{{ $result->titulo }}</li>
                        @endforeach
                    @endif
                </ul>
            @endif
<!--<button type="button" onclick="ConfirmSearch('foundInv','Busca por Titulo')" class="btn btn-primary"><i class="fa fa-search"></i>  Buscar</button> -->
</div>
<div class="form-group col-md-1">
<button type="button" onclick="ConfirmDel('clearCart','¿Confirmas Cancelar esta Venta?')" class="btn btn-secondary"><i class="fas fa-times"></i> Cancelar</button>
</div>
<div class="form-group col-md-1">
<button type="button" onclick="ConfirmSave('saveSale','¿Confirmas Guardar esta Venta?', '{{$evento[0]->id}}')" class="btn btn-success"><i class="fas fa-save"></i>  Guardar</button>
</div>
</div>
<div class="card card-info">
  <div class="card-header">
    <h2 class="card-title">{{$evento[0]->evento}}</h2>
    <div class="card-tools">
      <!-- Buttons, labels, and many other things can be placed here! -->
      <!-- Here is a label for example 
      <span class="badge badge-primary">Label</span>-->
    </div>
    <!-- /.card-tools -->
  </div>
  <!-- /.card-header -->
  <div class="card-body">
    <div class="form-row">
        <div class="form-group col-md-8">
           <div class="p-4 card card-outline card-warning">
    <table class="table">
      <thead class="thead-dark">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Titulo</th>
          <!--<th scope="col">Autor</th> -->
          <th scope="col">Precio</th>
          <th scope="col">Descuento</th>
          <th scope="col">Cantidad</th>
          <th scope="col">Acción</th>
        </tr>
      </thead>
      <tbody>
      @foreach ($cart as $item)
        <tr>
          <th scope="row">1</th>
          <td>{{$item->name}}</td>
          <!--<td>{{$item->autor}}</td>-->
          <td>${{number_format($item->attributes->precio_inventario,2)}}</td>
          <td>${{number_format($item->attributes->descuento,2)}}</td>
          <td>{{$item->quantity}}</td>
          <td>
          <button onclick="ConfirmUpdate('{{$item->id}}','updateItem','¿Quieres ajustar el precio de este Libro?')" class="btn btn-dark mbmobile">
                <i class="fas fa-edit"></i>
            </button> 
            <button onclick="Confirm('{{$item->id}}','removeItem','¿Confirmas Descartar este Libro?')" class="btn btn-dark mbmobile">
                <i class="fas fa-trash-alt"></i>
            </button> 
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>    
</div>          
        </div>
        <div class="form-group col-md-4">
            @include('livewire.ventas.detalles.total')
        </div>
    </div>
  </div>

  <div class="card-footer">
  Para Leer En Libertad AC.
  </div>
  <!-- /.card-footer -->
</div>


</div>
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/onScan/onscan.js"></script>
<script src="vendor/onScan/onscan.min.js"></script>

<script src="vendor/sweetalert2/sweetalert2.min.js"></script>

<link rel="stylesheet" href="vendor/sweetalert2/sweetalert2.min.css">

<script>
 // alert("alerta2");
 $(document).ready(function(){

  onScan.attachTo(document, {
    suffixKeyCodes: [13], // enter-key expected at the end of a scan
    onScan: function(sCode) { // Alternative to document.addEventListener('scan')
     // alert('codigo: '+ sCode);
      //livewire.emitTo('show-ventas','ScanCode',sCode);
      window.livewire.emit('scan-code',sCode)
    },
    onScanError: function(e){
      console.log(e);
    }
    
  });

  window.livewire.on('scan-notfound', Code => {
    swal.fire({
      title: 'No encontrado ¿Quieres Registrarlo?',
      html: `<div>
                <div class="form-group">
                    <label for="Titulo"></label>
                    <input  type="text" class="form-control" id="titulo" placeholder="Titulo de Libro">
                </div>
                <div class="form-group">
                    <label for="Autor"></label>
                    <input  type="text" class="form-control" id="autor" placeholder="Autor de Libro">
                </div>
                <div class="form-group">
                    <label for="precio"></label>
                    <input type="text" class="form-control" id="precio" placeholder="Precio">
                </div>
      </div>
  `,
      type: 'warning',
      showCancelButton: true,
      confirmButtonText: "Aseptar",
      cancelButtonText: "Cerrar",
    }).then(function(result){
    if(result.value){
      var titulo = $("#titulo").val();
      var autor = $("#autor").val();
      var precio =$("#precio").val();
      window.livewire.emit('cargarNuevo',titulo,autor,precio,Code)
     // alert(titulo)
      swal.cloce()
    }

  });
        });

});


function Confirm(id,eventName,txt){

  swal.fire({
    title: 'CONFIRMAR',
    text: txt,
    type: 'warning',
    showCancelButton: true,
    confirmButtonText: "Aseptar",
    cancelButtonText: "Cerrar",
  }).then(function(result){
    if(result.value){
      var res = window.livewire.emit(eventName,id)
     // alert(res)
      swal.cloce()
    }

  });
}

function ConfirmUpdate(id,eventName,txt){
    swal.fire({
    title: txt,
    html: `<div>
                <div class="input-group margin-bottom-sm">
                    <span class="input-group-addon"><i class="fas fa-dollar-sign fa-2x" aria-hidden="true"></i></span>
                    <input  type="text" class="form-control" id="monto_descuento" placeholder="Monto de Descuento">
                </div>

                
      </div>
  `,
    type: 'warning',
    showCancelButton: true,
    confirmButtonText: "Aseptar",
    cancelButtonText: "Cerrar",
  }).then(function(result){
    if(result.value){
      var descuento =$("#monto_descuento").val();
      var res = window.livewire.emit(eventName,id,descuento)
      //alert(res)
      swal.cloce()
    }

  });
}

function ConfirmDel(eventName,txt){

swal.fire({
  title: 'CONFIRMAR',
  text: txt,
  type: 'warning',
  showCancelButton: true,
  confirmButtonText: "Aseptar",
  cancelButtonText: "Cerrar",
}).then(function(result){
  if(result.value){
    window.livewire.emit(eventName)
    swal.cloce()
    
  }
});

}

function ConfirmSave(eventName,txt,idEvento){

swal.fire({
  title: 'CONFIRMAR',
  text: txt,
  type: 'warning',
  showCancelButton: true,
  confirmButtonText: "Aseptar",
  cancelButtonText: "Cerrar",
}).then(function(result){
  if(result.value){
    window.livewire.emit(eventName,idEvento)
    swal.cloce()
    
  }
});

}

$("#btn1").on("click",function(){
  window.livewire.emit('Varios','VARIOS 25')
});
$("#btn2").on("click",function(){
  window.livewire.emit('Varios','VARIOS 30')
});
$("#btn3").on("click",function(){
  window.livewire.emit('Varios','VARIOS 40')
});
$("#btn4").on("click",function(){
  window.livewire.emit('Varios','VARIOS 50')
});
$("#btn5").on("click",function(){
  window.livewire.emit('Varios','VARIOS 60')
});
$("#btn6").on("click",function(){
  window.livewire.emit('Varios','VARIOS 70')
});
$("#btn7").on("click",function(){
  window.livewire.emit('Varios','VARIOS 80')
});
$("#btn8").on("click",function(){
  window.livewire.emit('Varios','VARIOS 90')
});
$("#btn9").on("click",function(){
  window.livewire.emit('Varios','VARIOS 100')
});
$("#btn10").on("click",function(){
  window.livewire.emit('Varios','VARIOS 150')
});
$("#btn11").on("click",function(){
  window.livewire.emit('Varios','VARIOS 170')
});
$("#btn12").on("click",function(){
  window.livewire.emit('Varios','VARIOS 250')
});

$("#btn13").on("click",function(){
  window.livewire.emit('Varios','VARIOS 20')
});
$("#btn14").on("click",function(){
  window.livewire.emit('Varios','VARIOS 75')
});
$("#btn15").on("click",function(){
  window.livewire.emit('Varios','VARIOS 200')
});

/*
$("#btn_cambiar").on("click",function(){

  swal.fire({
    title: 'CONTIRMAR',
    text: 'Confirma modificar el total?',
    type: 'warning',
    showCancelButton: true,
    confirmButtonText: "Aseptar",
    cancelButtonText: "Cerrar",
  }).then(function(result){
    if(result.value){
      var monto = $("#txt_ajuste").val();
      window.livewire.emit('ajuste',monto)
      swal.cloce()
      $("#txt_ajuste").val('');
    }

  });

}); */


/*
document.addEventListener('DOMContentLoaded', function(){
        window.livewire.on('scan-ok', M => {
            alert(M);
        });
    }) */
</script>