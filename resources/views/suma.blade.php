@extends('layouts.app') <!-- Aqui indicamos que usaremos el template -->

@section('content')

    <h2>Sumar 2 numeros</h2>

    <form action="/suma" method="POST">

        <!-- Va a pedir informacion de quien lo envia, para que laravel pueda enviarle permisos de solicitud o no -->
        @csrf
        <label for="num1">Numero 1:</label>
        <input type="number" name="num1" id="num1" required>

        <br>

        <label for="num2">Numero 2:</label>
        <input type="number" name="num2" id="num2" required>

        <br>

        <button type="submit">Sumar</button>
    </form>

    <br>

    <!-- Valida si hay resultado -->
    <!-- con blade @ -->
    @if(isset($suma))
        <h3>resultado de la suma: {{ $suma }}</h3>
    @endif

@endsection
