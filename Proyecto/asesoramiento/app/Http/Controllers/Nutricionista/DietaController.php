<?php

namespace App\Http\Controllers\Nutricionista;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dieta; // Usamos el Modelo Dieta que mapea a la tabla 'dietas' (plural)
use App\Models\CategoriaImc; // Usamos el Modelo CategoriaImc que mapea a la tabla 'categorias_imc' (PLURAL)
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str; // Para Str::limit en la vista index

class DietaController extends Controller
{
    /**
     * Mostrar una lista de las dietas.
     */
    public function index()
    {
        // Nota: Esta linea busca en la tabla 'dietas' (plural), no en 'categoria_imcs'.
        // Si el error de tabla singular sale aqui, es porque alguna otra parte
        // (como una relacion en el Modelo Dieta o la vista misma) esta buscando la tabla singular.
        $dietas = Dieta::orderBy('categoria')->get();

        return view('nutricionista.dietas.index', compact('dietas'));
    }

    /**
     * Mostrar el formulario para crear una nueva dieta.
     */
    public function create()
    {
        // Nota: Esta linea usa el Modelo CategoriaImc. Este modelo mapea a la tabla 'categorias_imc' (PLURAL).
        // Si la tabla 'categorias_imc' existe y se llama asi, este comando NO buscara la tabla singular.
        $categorias = CategoriaImc::orderBy('nombre_categoria')->get();

        return view('nutricionista.dietas.create', compact('categorias'));
    }

    /**
     * Guardar una nueva dieta en la base de datos.
     */
    public function store(Request $request)
    {
        // La validacion 'exists:categorias_imc,nombre_categoria' verifica que la categoria exista
        // en la tabla 'categorias_imc' (PLURAL).
        $request->validate([
            'categoria' => 'required|string|exists:categorias_imc,nombre_categoria',
            'descripcion_dieta' => 'required|string',
        ]);

        $dieta = new Dieta();
        $dieta->categoria = $request->categoria;
        $dieta->descripcion_dieta = $request->descripcion_dieta;
        $dieta->creado_por_id = Auth::id(); // Asumiendo que tienes este campo y lo quieres llenar

        $dieta->save();

        return redirect()->route('nutricionista.dietas.index')->with('success', 'Dieta creada con éxito.');
    }

    /**
     * Mostrar el formulario para editar una dieta existente.
     */
    public function edit(Dieta $dieta)
    {
        // Nota: Igual que en create, esta linea usa el Modelo CategoriaImc que mapea a la tabla 'categorias_imc' (PLURAL).
         $categorias = CategoriaImc::orderBy('nombre_categoria')->get();

        return view('nutricionista.dietas.edit', compact('dieta', 'categorias'));
    }

    /**
     * Actualizar una dieta existente en la base de datos.
     */
    public function update(Request $request, Dieta $dieta)
    {
         $request->validate([
            'categoria' => 'required|string|exists:categorias_imc,nombre_categoria',
            'descripcion_dieta' => 'required|string',
         ]);

         $dieta->categoria = $request->categoria;
         $dieta->descripcion_dieta = $request->descripcion_dieta;

         $dieta->save();

         return redirect()->route('nutricionista.dietas.index')->with('success', 'Dieta actualizada con éxito.');
    }

    /**
     * Eliminar una dieta de la base de datos.
     */
    public function destroy(Dieta $dieta)
    {
        $dieta->delete();

        return redirect()->route('nutricionista.dietas.index')->with('success', 'Dieta eliminada con éxito.');
    }
}