<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
   public function index(Request $request)
{
    $q = trim((string) $request->query('q', ''));

    $equipos = Equipo::withCount('jugadores')
        ->when($q !== '', function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nombre', 'like', "%{$q}%")
                    ->orWhere('ciudad', 'like', "%{$q}%")
                    ->orWhere('entrenador', 'like', "%{$q}%");
            });
        })
        ->orderBy('nombre')
        ->paginate(10)
        ->withQueryString();

    return view('equipos.index', compact('equipos', 'q'));
}
public function show(Equipo $equipo)
{
    $jugadores = $equipo->jugadores()->orderBy('numero_camiseta')->get();

    return view('equipos.show', compact('equipo', 'jugadores'));
}

    public function edit(Equipo $equipo)
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        $equipo->update($this->validar($request, $equipo));

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }

    private function validar(Request $request, ?Equipo $equipo = null): array
    {
        return $request->validate([
            'nombre'     => ['required', 'string', 'max:100',
                             Rule::unique('equipos', 'nombre')->ignore($equipo?->id)],
            'ciudad'     => ['required', 'string', 'max:100'],
            'entrenador' => ['required', 'string', 'max:100'],
        ]);
    }
}