<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Libro;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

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
        ], [
            'autor_id.required' => 'Debes elegir un autor.',
            'autor_id.exists' => 'El autor seleccionado no existe.',
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede superar los 200 caracteres.',
            'isbn.required' => 'El ISBN es obligatorio.',
            'isbn.regex' => 'El ISBN debe tener 10 o 13 dígitos, sin guiones.',
            'isbn.unique' => 'Ya existe un libro con ese ISBN.',
            'anio_publicacion.required' => 'El año de publicación es obligatorio.',
            'anio_publicacion.integer' => 'El año de publicación debe ser un número entero.',
            'anio_publicacion.between' => 'El año de publicación debe estar entre 1000 y ' . date('Y') . '.',
            'paginas.integer' => 'El número de páginas debe ser un número entero.',
            'paginas.min' => 'El número de páginas debe ser al menos 1.',
            'paginas.max' => 'El número de páginas no puede superar 65535.',
            'sinopsis.max' => 'La sinopsis no puede superar los 2000 caracteres.',
        ]);

        try {
            Libro::create($datos);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo guardar el libro por un error de base de datos.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Ha ocurrido un error inesperado al guardar el libro.');
        }

        return redirect()->route('libro.index')
            ->with('success', 'Libro creado correctamente.');
    }
}