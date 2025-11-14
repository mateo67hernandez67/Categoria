@extends('layout')
@sectiom('title','Categorias')
@section('contenido')
<h3 class="mt-4">Listado de categorias</h3>
<div class="text-end">
    <a href="{{ url('categorias/create') }}" class="btn btn-primary">Nuevo</a>
</div>
<table class="table">
    <thead>
        <th>Nombre</th>
        <th>Descripcion</th>
        <th>Acciones</th>
    </thead>
    <tbody>
         @foreach($datos as $categoria)
            <tr>
                <td>
                    {{ $categoria->nombre }}
                </td>
                <td>
                    {{ $categoria->descripcion }}
                </td>
                <td>
                    Editar - Eliminar 
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@stop()