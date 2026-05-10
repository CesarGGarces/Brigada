<head>
@livewireStyles
@livewireScripts
</head>

@extends('adminlte::page')

@section('title', 'Panel de Brigada')

<div class="container">

@section('content_header')

    <h1>Lista de Ventas</h1>
@stop

@section('content')

@livewire('show-ventas-inventario')
    
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    @livewireStyles

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script>

<script>    
    $(document).ready(function(){
        $("[id$=btnExcel]").click(function(e) {
    	    window.open('data:application/vnd.ms-excel,' + encodeURIComponent( $('div[id$=dvData]').html()));
       	    e.preventDefault();
        });
    });    
</script>

@stop

</div>