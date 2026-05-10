<head>
@livewireStyles
@livewireScripts
</head>

@extends('adminlte::page')

@section('title', 'Inventario Feria')

<div class="container">

@section('content_header')

    <h1>Lista de Libros (Inventario de Salida)</h1>
@stop

@section('content')

@livewire('show-inventario-ferias')
    
@stop

@section('css')

    <link rel="stylesheet" href="vendor/datatables/css/dataTables.bootstrap4.min.css">
    
@stop

@section('js')
<script src="vendor/jquery/jquery.js"></script>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/js/datatables/jquery.dataTables.min.js"></script>
<script src="vendor/js/datatables/dataTables.bootstrap4.min.js"></script>


 <script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js" ></script>
 <script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js" ></script>

 <script src="vendor/sweetalert2/sweetalert2.min.js"></script>

<link rel="stylesheet" href="vendor/sweetalert2/sweetalert2.min.css">



<script>    
   $(document).ready(function () {
        $('#tb_libros').DataTable();
    });     
</script>

@stop

</div>