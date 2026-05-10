<head>
@livewireStyles
@livewireScripts
</head>

@extends('adminlte::page')

@section('title', 'Panel de Brigada')

<div class="container">

@section('content_header')

    <h1>Lista de Editoriales</h1>
@stop

@section('content')

@livewire('tipo-editoriales')
    
@stop

</div>