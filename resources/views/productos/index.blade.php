@extends('layouts.app') <!-- Aqui indicamos que usaremos el template -->

@section('content')

    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
            <tr>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->precio }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

@endsection
