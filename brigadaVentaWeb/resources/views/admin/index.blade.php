<head>
@livewireStyles
@livewireScripts

</head>

@extends('adminlte::page')

@section('title', 'Panel de Brigada')


@section('content_header')
   <!-- <h1>Panel de control</h1> -->
@stop

@section('content')
   <!-- <p>Este es el panel de control.</p> -->
   
   @livewire('show-ventas')


@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    @livewireStyles

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script>

 
    <script> 

   // $('.datepicker').datepicker('show');
    /*window.livewire.on('closeModal', () => {
		$('#createDataModal').modal('hide');
	}); */
    
       /* Swal.fire(
            'Good job!',
             'You clicked the button!',
            'success'
        ) 

        document.addEventListener('DOMContentLoaded', function(){
        livewire.on('scan-code', action => {
            $('#code').val('');
        });
    })*/
        
    </script>

@stop