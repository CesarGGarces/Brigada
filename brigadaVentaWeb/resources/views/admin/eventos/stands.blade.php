<head>
@livewireStyles
@livewireScripts
</head>

@extends('adminlte::page')

@section('title', 'Panel de Brigada')

<div class="container">

@section('content_header')

    <h1>Lista de Stands</h1>
@stop

@section('content')

@livewire('show-stands')
    
@stop

</div>

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script>
 
    <script> 
    @stop