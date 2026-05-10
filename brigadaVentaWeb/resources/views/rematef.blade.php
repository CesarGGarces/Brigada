
<!DOCTYPE html>
<html lang="en">
    <head><meta charset="utf-8">
        
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Para Leer En Libertad</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <div class="form-group col-md-1">
                    <img src="vendor/adminlte/dist/img/para_leer_en_libertad.jpeg" width="94" height="125" class="img-fluid" alt="Responsive image">
                </div>
                <div class="form-group col-md-6">
                    <a class="navbar-brand" href="#">Para Leer En Libertad AC.</a>
                </div>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                </div>
            </div>
        </nav>
<div class="container">

<div class="text-center mt-5">
                <h1>Registro al Remate de Libros</h1>
                <p class="lead">La asignación del lugar estara sujeta a disponibilidad</p>
               <!-- <p>Para Leer En Libertad AC.</p> -->
    </div> 
       
       @if($RemateForm[0]->activo == 1) 
            <div class="card bg-light border-info">
                <input type="text" id="mensaje" value ="{{ Session::get('mensaje')}}"style="display:none">
            @if(Session::has('mensaje'))
                 @if(Session::get('mensaje') == 'correcto')
                    <div class="alert alert-success" role="alert" id='elert_hecho'>
                        <h4 class="alert-heading">Tu Registro se Guardo Correctamente!</h4>
                        <p>Muchas gracias por registrar tu solicitud, en breve <b>Recibiras un correo de confirmación (si no lo visualizas revisar en SPAM )</b> para continuar con el proceso.</p>
                        <hr>
                        <p class="mb-0">Te recordamos que la asignación del lugar estara sujeta a disponibilidad.</p>
                    </div>
                 @elseif(Session::get('mensaje') == 'correctoUp')
                 <div class="alert alert-success" role="alert" id='elert_hecho'>
                        <h4 class="alert-heading">Tus Documentos se Guardo Correctamente!</h4>
                        <p>Muchas gracias con esto concluye tu registro, en breve <b>Recibiras un correo de confirmación (si no lo visualizas revisar en SPAM )</b>.</p>
                        
                    </div>
                 @else 
                 <div class="alert alert-danger" role="alert" id='elert_hecho'>
                        <h4 class="alert-heading">Ups no se Guardo el Registro!</h4>
                        <p>Intentalo mas tarde, si el problema continua ponte en contacto con nosotros para solucionar el problema.</p>
                        <hr>
                        <p class="mb-0">Te recordamos que la asignación del lugar estara sujeta a disponibilidad.</p>
                    </div>
                 @endif   
            @else

                <!--<div class="card mb-3">
                    <img class="card-img-top" src="vendor/adminlte/dist/img/remate2023.jpg" alt="Card image cap"> 

                </div>-->


                @if(count($errors)>0)
                <div class="alert alert-danger" role="alert">
                    <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }} </li>
                    @endforeach
                    </ul>
                </div>

                @endif

                <div class="card-header">Registro de Editoriales</div>

                
                    <div id="dat_reg"></div>

                        <h4 class="alert-heading">¡Registro CERRADO!</h4>
                        <p>El periodo de registro termino,ingresa tu correo para consultar tu registro, <b>si te registraste como nuevo continuas en lista de espera</B> y tendras que esperar hasta el 15 de julio para notificarte si fue posible asignste un lugar.</p>
                    </div>
                
               <!-- <div class="card-body" id="form_reg">
                    <div class="p-3 mb-2 bg-warning text-dark" id="war_nuevo"><h3>Eres nuevo participante en el Remate de libros por lo tanto te colocaremos en lista de espera por espacios disponibles <b>(este registro no te asegura un lugar)</b></h3></div>
                    <form action="{{url('/RemateLibros')}}" method="post"  enctype="multipart/form-data"> 
                         @csrf 
                    
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Nombre de la editorial</label>
                                <input  type="text" class="form-control" name="nombre_editorial" value="{{old('nombre_editorial')}}" id="nombre_editorial" placeholder="Nombre de Editorial">@error('nombre_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                                <input  type="text" class="form-control" name="nuevo" value="1" id="nuevo" style="display:none">
                                <input  type="text" class="form-control"   id="stanAnterior" style="display:none">
                            </div>
                            <div class="form-group col-md-6">
                                <label> Contacto</label>
                                <input  type="text" class="form-control" name="contacto" value="{{old('contacto')}}" id="contacto" placeholder="Contacto">@error('contacto') <span class="error text-danger">{{ $message }}</span> @enderror
               
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label> Teléfono</label>
                                <input  type="text" class="form-control" name="telefono" value="{{old('telefono')}}" id="telefono" placeholder="Telefono">@error('telefono') <span class="error text-danger">{{ $message }}</span> @enderror
              
                            </div>
                            <div class="form-group col-md-6">
                                <label>Email</label>
                                <input type="text" class="form-control" name="correo" id="correo" value="{{old('correo')}}" placeholder="Correo">@error('correo') <span class="error text-danger">{{ $message }}</span> @enderror
              
                            </div>
                            
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="nombre_stand">Nombre que quiere aparezca en el stand</label>
                                <input  type="text" class="form-control" name="nombre_stand" id="nombre_stand" value="{{old('nombre_stand')}}" placeholder="Nombre del Stand">@error('nombre_stand') <span class="error text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="id_tipo_editorial">Tipo de editorial</label>
                                <select class="form-control" name="id_tipo_editorial" id="id_tipo_editorial"> 
                                
                                    <option value="0">Selecciona Tipo de Editorial</option>
                                    @foreach($SelectTipoEditoriales as $SelectTipoEditorial)
                                        @if (old('id_tipo_editorial') == $SelectTipoEditorial->id)
                                        <option value="{{ $SelectTipoEditorial->id }}" selected>{{ $SelectTipoEditorial->tipo }}</option>
                                        @else
                                        <option value="{{$SelectTipoEditorial->id}}">{{$SelectTipoEditorial->tipo}}</option>
                                        @endif
                                    @endforeach
                                </select>@error('id_tipo_editorial') <span class="error text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="id_evento">Evento</label>
                                <select class="form-control" name="id_evento" id="id_evento">
                                    <option value="0">Selecciona Evento</option>
                                    @foreach($SelectEventos as $SelectEvento)
                                        @if (old('id_evento') == $SelectEvento->id)
                                        <option value="{{ $SelectEvento->id }}" selected>{{ $SelectEvento->evento }}</option>
                                        @else
                                        <option value="{{$SelectEvento->id}}">{{$SelectEvento->evento}}</option>
                                        @endif
                                    
                                    @endforeach
                                </select>@error('id_evento') <span class="error text-danger">{{ $message }}</span> @enderror
                            </div>
                          
                            <div class="form-group col-md-6">

                                <label for="id_stands">Stands</label>
                                <select class="form-control" name="id_stands" id="id_stands">
                                    
                                </select>@error('id_stands') <span class="error text-danger">{{ $message }}</span> @enderror
                                
                            </div>
                        </div>
                          
                          <button type="submit" class="btn btn-info">Guardar</button>
                        </form>
                    </div>
                    <div class="card-footer text-muted">
                         Para Leer En Libertad AC.
                    </div>
                </div>    -->           
                @endif
            </div>
        @else
            <div class="alert alert-secondary" role="alert" id='elert_hecho'>
                    <h4 class="alert-heading">¡Registro CERRADO!</h4>
                    <p>El periodo de registro termino, si te registraste podrás consultar tu registro aquí.</p>
                   <!-- <button type="button" class="btn btn-info" id="btn_consulta">Consulta tu registro</button> -->

                    <div id="cont_reg">

                    </div>
                    
            </div>
        @endif
</div>
<br><br><br>
<!-- Bootstrap core JS-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>


<!--      formulario           -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script> 
var tablones;
var sillas;
$(document).ready(function() {
    $("#dat_reg").hide();
    
    var mensaje=  $('#mensaje').val();
    //alert(mensaje);

    

    if(mensaje === '' )
    {
        var _abierto ='{{$RemateForm[0]->activo}}';
        if(_abierto == '1'){
            Swal.fire({
                title: 'Si participaste en el remate anterior o ya realizaste tu registro ingresa tu correo',
                input: 'text',
                allowOutsideClick: false,

                showCancelButton: true,
                confirmButtonText: 'Entrar',
                cancelButtonText: 'No participe en el remate anterior',
                showLoaderOnConfirm: true,
  
            }).then((result) => {
                if (result.value) {
                    $.get('buscarEditorialAjax/'+result.value+'',function(data) {
                        //alert(JSON.stringify(data));
                       // alert(data['paso2']);
                      //  alert(data['dias']);
                        var urlUp = "{{url('/RemateLibros')}}";
                        urlUp= urlUp+"/"+data[0].id;
                        //alert(urlUp);
                        tablones = data[0].tablones;
                        sillas = data[0].sillas;
                        if(data[0].id_evento == '1'){
                            $("#war_nuevo").hide();
                            $("#nombre_editorial").val(data[0].nombre_editorial);   
                            $("#contacto").val(data[0].contacto); 
                            $("#telefono").val(data[0].telefono); 
                            $("#correo").val(data[0].correo); 
                            $("#nombre_stand").val(data[0].nombre_stand); 
                            $("#nuevo").val("0");
                            $("#stanAnterior").val(data[0].cantidad)
                            $("#id_tipo_editorial option[value='"+data[0].id_tipo_editorial+"']").attr("selected", true);
                        }
                        else{
                            $("#form_reg").hide();
                            $("#dat_reg").show();
                            if(data[0].comp_pago === null &&  data[0].comp_pago === null){                            
                            var html_reg = '<div class="row row-cols-1 row-cols-md-2 g-4">'+
                                '<div class="col"><div class="card" style="width: 28rem;">'+
                                    '<div class="card-body">'+
                                    '<p><h3 class="text-info">Datos del registro</h3> </p>'+
                                    '<p>Evento : <b>'+data[0].evento+' </b> </p>'+
                                    '<p>Nombre de la editorial : <b>'+data[0].nombre_editorial+' </b> </p>'+
                                    '<p>Tipo : <b>'+data[0].tipo+' </b> </p>'+
                                    '<p>Contacto : <b>'+data[0].contacto+' </b> </p>'+
                                    '<p>Telefono : <b>'+data[0].telefono+' </b> </p>'+
                                    '<p>Correo : <b>'+data[0].correo+' </b> </p>'+
                                    '<p>Nombre Stand : <b>'+data[0].nombre_stand+' </b> </p>'+
                                    '<p>Stands : <b>'+data[0].detalle+' </b> </p>'+
                                    '<h5>Solamente se te puede asignar como maximo <b>'+data[0].tablones+' </b> tablones y <b>'+data[0].sillas+' </b> sillas </h5>'+
                                    '</div></div></div>';

                                    if(data['paso2'] == '1'){
                                        html_reg += '<div class="col">'+
                                        '<div class="card" style="width: 32rem;">'+
                                            '<div class="card-body">'+
                                            '<form action="'+urlUp+'" method="post"  enctype="multipart/form-data">'+
                                            '@csrf'+
                                            '{{method_field("PATCH")}}'+
                                            '<div class="form-row">'+
                                                '<div class="form-group col-md-6">'+
                                                    '<label><b>¿Cuantos tablones requieres?</b></label>'+
                                                    '<input type="number" class="form-control" id="tablones" name="tablones" >'+
                                                    '<p class="text-danger" id="tab_error">*cantidad superior a la permitida</p>'+
                                                '</div>'+
                                                '<div class="form-group col-md-6">'+
                                                    '<label><b>¿Cuantas Sillas requieres?</b></label>'+
                                                    '<input type="number" class="form-control" id="sillas" name="sillas">'+
                                                    '<p class="text-danger" id="silla_error">*cantidad superior a la permitida</p>'+
                                                '</div>'+
                                            '</div>'+
                                            '<label><b>Carga Comprobante de pago</b></label>'+
                                            '<input  type="file" class="form-control" name="comp_pago"  id="comp_pago" >'+
                                            '<p class="text-danger">*obligatorio</p>'+
                                    
                                            '<label><b>Carga Carta Compromiso</b></label>'+
                                            '<input  type="file" class="form-control" name="carta_comp"  id="carta_comp" >'+
                                            '<p class="text-danger">*obligatorio</p>'+
                                    
                                            '<div class="form-check">'+
                                                '<input class="form-check-input" type="checkbox" value="1" name="factura" id="checkFiscal">'+
                                                '<label class="form-check-label" for=""><b>¿Requieres Factura?</b></label>'+
                                            '</div>'+
                                            '<label id="lbl_sitFi"><b>Carga Constancia de Situación Fiscal</b></label>'+
                                            '<input  type="file" class="form-control" name="sit_fiscal"  id="sit_fiscal" style="display:none">'+
                                            '<br>'+
                                            '<button type="submit" class="btn btn-info" id="btn_up">Guardar</button>'
                                            '</form>'
                                        '</div></div></div></div>';
                                    }else{
                                             html_reg += '<div class="col"><div class="card" ">'+
                                                '<div class="card-body">'+
                                                    '<div class="p-3 mb-2 bg-warning text-dark">'+
                                                    '<p><h3>Aún no puedes cargar tus documentos</h3></p>'+
                                                    '</div>'+
                                                    '<br><br>'+
                                                    '<p><h3>Faltan <b class="text-info">'+data['dias']+'</b> dias para que se habilite lacarga de documentos.  </h3></p>'+
                                            '</div></div></div></div>';    
                                    }
                                
                            $("#dat_reg").append( html_reg );
                            $("#lbl_sitFi") .hide();
                            $("#btn_up").hide();
                            $("#tab_error").hide();
                            $("#silla_error").hide();
                            } else{
                                var html_reg = '<div class="row row-cols-1 row-cols-md-2 g-4">'+
                                '<div class="col"><div class="card" >'+
                                '<div class="p-3 mb-2 bg-success text-white">Proceso Completado</div>'+
                                    '<div class="card-body">'+
                                    '<h5>Datos del registro</h5>'+
                                    '<p>Evento : <b>'+data[0].evento+' </b> </p>'+
                                    '<p>Nombre de la editorial : <b>'+data[0].nombre_editorial+' </b> </p>'+
                                    '<p>Tipo : <b>'+data[0].tipo+' </b> </p>'+
                                    '<p>Contacto : <b>'+data[0].contacto+' </b> </p>'+
                                    '<p>Telefono : <b>'+data[0].telefono+' </b> </p>'+
                                    '<p>Correo : <b>'+data[0].correo+' </b> </p>'+
                                    '<p>Nombre Stand : <b>'+data[0].nombre_stand+' </b> </p>'+
                                    '<p>Stands : <b>'+data[0].detalle+' </b> </p>'+
                                    '</div></div></div></div>';
                                
                                    
                                    $("#dat_reg").append( html_reg );
                            }
                        }
                       
                    })
                }
            })
        }
    }
    $('#id_evento').on('change',function (){
            
        var evento_id = $(this).val();
        $.get('buscarStands/'+evento_id+'',function(data) {
            //alert( "Data Loaded: " + data[0].detalle );
            var cantidad = Number($("#stanAnterior").val()) ;
            var nuevo = $("#nuevo").val();
            //alert(nuevo);
            var html_select ='<option value="0">Selecciona Stands</option>';
            
            if(nuevo == '1'){
                for(var i=0; i<data.length; ++i)
                    html_select += '<option value="'+data[i].id+'">'+data[i].detalle+'</option>';
                    $('#id_stands').html(html_select); 
            }
            if(nuevo == '0'){
                for(var i=0; i<cantidad; ++i)
                    html_select += '<option value="'+data[i].id+'">'+data[i].detalle+'</option>';
                    $('#id_stands').html(html_select); 
            }
        }) 
    })
    
    $("#btn_consulta").on( "click", function() {
        $(this).hide();
        Swal.fire({
            title: 'Ingresa tu correo',
            input: 'text',
            allowOutsideClick: false,

            showCancelButton: false,
            confirmButtonText: 'Entrar',
            cancelButtonText: 'Cerrar',
            showLoaderOnConfirm: true,
  
        }).then((result) => {
            if (result.value) {
                $.get('EditorialRegistradaAjax/'+result.value+'',function(data) {
                   // alert(JSON.stringify(data[0].id));
                   
                    var html_reg = '<div class="card" style="width: 28rem;">'+
                                    '<div class="card-body">'+
                                    '<h5>Datos del registro</h5>'+
                                    '<p>Evento : <b>'+data[0].evento+' </b> </p>'+
                                    '<p>Nombre de la editorial : <b>'+data[0].nombre_editorial+' </b> </p>'+
                                    '<p>Tipo : <b>'+data[0].tipo+' </b> </p>'+
                                    '<p>Contacto : <b>'+data[0].contacto+' </b> </p>'+
                                    '<p>Telefono : <b>'+data[0].telefono+' </b> </p>'+
                                    '<p>Correo : <b>'+data[0].correo+' </b> </p>'+
                                    '<p>Nombre Stand : <b>'+data[0].nombre_stand+' </b> </p>'+
                                    '<p>Stands : <b>'+data[0].detalle+' </b> </p>';

                    html_reg += '</div></div>';
                    $("#cont_reg").append( html_reg );

                 /*   $("#nombre_editorial").val(data[0].nombre_editorial);   
                    $("#contacto").val(data[0].contacto); 
                    $("#telefono").val(data[0].telefono); 
                    $("#correo").val(data[0].correo); 
                    $("#nombre_stand").val(data[0].nombre_stand); 
                    $("#id_tipo_editorial option[value='"+data[0].id_tipo_editorial+"']").attr("selected", true); */
                })
            }
        })
    });

   // $('.datepicker').datepicker('show');
    /*window.livewire.on('closeModal', () => {
		$('#createDataModal').modal('hide');
	}); */
   // $("#checkFiscal").change(function() {
    

});   

$(document).on( "change", "#checkFiscal",function() {
        if($('#checkFiscal').is(":checked"))
        {
            $("#sit_fiscal").css("display", "block");
            $("#lbl_sitFi") .show();
        }
        else{
            $("#sit_fiscal").css("display", "none");
            $("#sit_fiscal").val(null);
            $("#lbl_sitFi") .hide();
        }
}); 

$(document).on( "change", "#comp_pago",function() {
    //alert($("#carta_comp").val());
    if($("#comp_pago").val() != '' && $("#carta_comp").val() != '' ){
        $("#btn_up").show();
    }else{
        $("#btn_up").hide();
    }
});
$(document).on( "change", "#carta_comp",function() {
    if($("#comp_pago").val() != '' && $("#carta_comp").val() != '' ){
        $("#btn_up").show();
    }else{
        $("#btn_up").hide();
    }
});

$(document).on( "change", "#tablones",function() {
    if($("#tablones").val() > tablones ){
        $("#tab_error").show();
        $("#tablones").val('');
                            
    }else{
        $("#tab_error").hide();
    }
});
$(document).on( "change", "#sillas",function() {
    if($("#sillas").val() > tablones ){
        $("#silla_error").show();
        $("#sillas").val('');
                            
    }else{
        $("#silla_error").hide();
    }
});
    </script>

