<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autor::orderBy('apellidos')->orderBy('nombre')->get();

        return view('autor.index', compact('autores'));
    }

    public function create(): View
    {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // La validación va FUERA del try: ValidationException es un Throwable
        // y, si estuviera dentro, el catch se la tragaría.
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => [
                'required', 'string', 'max:150',
                Rule::unique('autors', 'apellidos')->where('nombre', $request->input('nombre')),
            ],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ], [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no pueden superar los 150 caracteres.',
            'apellidos.unique' => 'Ya existe un autor con ese nombre y apellidos.',
            'nacionalidad.max' => 'La nacionalidad no puede superar los 60 caracteres.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no es válida.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ]);

        try {
            Autor::create($datos);
        } catch (QueryException $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'No se pudo guardar el autor por un error de base de datos.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Ha ocurrido un error inesperado al guardar el autor.');
        }

        return redirect()->route('autor.index')
            ->with('success', 'Autor creado correctamente.');
    }
}