
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Para Leer En Libertad</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap) -->
    <link href="css/styles.css" rel="stylesheet" />
    @livewireStyles
    @livewireScripts
</head> 
<div>
       <!--  Responsive navbar -->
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
    <div class="text-center mt-5">
            <h1>Descarga de Libros</h1>
            <!-- <p>Para Leer En Libertad AC.</p> -->
        </div>

<!--
@section('content')

@livewire('descarga-libros')
    
@stop -->


    <div class="container py-4">

    @livewire('descarga-libros')


       

    </div> 
    <br><br><br>
    <!-- Bootstrap core JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS -->
    <script src="js/scripts.js"></script>


          
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

Swal.fire({
  title: 'Ingresa tu correo',
  input: 'text',
  allowOutsideClick: false,

  showCancelButton: false,
  confirmButtonText: 'Entrar',
  showLoaderOnConfirm: true,
 
}).then((result) => {
    if (result.value) {
 
 $.ajax({

     url:rutaOculta+"ajax/carrito.ajax.php",
     method:"POST",
     data: datos,
     cache: false,
     contentType: false,
     processData:false,

     success: function(respuesta){


         if(respuesta != false){

             Swal.fire({
                 icon: "warning",
                 title: "¡Ya esta inscrito en esta clase!",
                 text: "",
                 showConfirmButton: true,

               });

         }else{

             window.location = rutaOculta+"perfil";

         }

     }

 });
}
})
 

     
 </script>


<style>
    input[type=radio] {
    width: 30px;
    height: 30px;
}
</style>
</div>