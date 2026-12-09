@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Libros</h1>
        <a href="{{ route('libro.create') }}" class="btn btn-primary">Nuevo libro</a>
    </div>

    @if ($libros->isEmpty())
        <div class="alert alert-info">Todavía no hay libros.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>ISBN</th>
                        <th>Año</th>
                        <th>Páginas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($libros as $libro)
                        <tr>
                            <td>{{ $libro->titulo }}</td>
                            <td>{{ $libro->autor->nombre }} {{ $libro->autor->apellidos }}</td>
                            <td>{{ $libro->isbn }}</td>
                            <td>{{ $libro->anio_publicacion }}</td>
                            <td>{{ $libro->paginas ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection