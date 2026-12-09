@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-4">Panel de administración</h1>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-4">{{ $totalAutores }}</div>
                    <p class="card-text">Autores</p>
                    <a href="{{ route('autor.index') }}" class="btn btn-outline-primary btn-sm">Ver autores</a>
                    <a href="{{ route('autor.create') }}" class="btn btn-primary btn-sm">Nuevo autor</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-4">{{ $totalLibros }}</div>
                    <p class="card-text">Libros</p>
                    <a href="{{ route('libro.index') }}" class="btn btn-outline-primary btn-sm">Ver libros</a>
                    <a href="{{ route('libro.create') }}" class="btn btn-primary btn-sm">Nuevo libro</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection