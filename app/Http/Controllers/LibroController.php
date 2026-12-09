<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibroController extends Controller
{
    public function index(): View
    {
        $libros = Libro::with('autor')->orderBy('titulo')->get();

        return view('libro.index', compact('libros'));
    }

    public function create(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('libro.create', compact('autores'));
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'autor_id' => ['required', 'exists:autors,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => ['required', 'regex:/^(\d{10}|\d{13})$/', 'unique:libros,isbn'],
            'anio_publicacion' => ['required', 'integer', 'between:1000,' . date('Y')],
            'paginas' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'sinopsis' => ['nullable', 'string', 'max:2000'],
        ]);

        Libro::create($datos);

        return redirect()->route('libro.index')->with('status', 'Libro creado.');
    }
}