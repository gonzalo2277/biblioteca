<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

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
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellidos' => [
                'required', 'string', 'max:150',
                // el par nombre + apellidos no se puede repetir
                Rule::unique('autors')->where('nombre', $request->nombre),
            ],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
        ]);

        Autor::create($datos);

        return redirect()->route('autor.index')->with('status', 'Autor creado.');
    }
}