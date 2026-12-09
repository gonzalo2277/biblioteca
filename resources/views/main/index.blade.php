@extends('layouts.app')

@section('content')
<div class="container">
    <div class="p-5 bg-light rounded-3">
        <h1 class="display-5 fw-bold">Biblioteca</h1>
        <p class="fs-5">Catálogo de autores y libros.</p>

        @guest
            <a class="btn btn-primary" href="{{ route('login') }}">Iniciar sesión</a>
        @else
            @if (auth()->user()->role === 'admin')
                <a class="btn btn-primary" href="{{ route('admin.index') }}">Ir al panel</a>
            @else
                <a class="btn btn-primary" href="{{ route('home') }}">Mi cuenta</a>
            @endif
        @endguest
    </div>
</div>
@endsection