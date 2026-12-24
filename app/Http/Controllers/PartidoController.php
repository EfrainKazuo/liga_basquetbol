<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartidoController extends Controller
{
    public function index()
    {
        $enJuego = $this->consultarPorEstado('en_juego', 'desc');
        $idsEnJuego = $enJuego->pluck('id');

        $proximos = $this->consultarPorEstado('programado', 'asc', $idsEnJuego);
        $idsOcupados = $idsEnJuego->merge($proximos->pluck('id'));

        $finalizados = $this->consultarPorEstado('finalizado', 'desc', $idsOcupados);

        $contadores = [
            'proximos'    => $proximos->count(),
            'en_juego'    => $enJuego->count(),
            'finalizados' => $finalizados->count(),
        ];

        return view('partidos.index', compact('enJuego', 'proximos', 'finalizados', 'contadores'));
    }

    private function consultarPorEstado(string $estado, string $direccion, $excluirIds = null)
    {
        return Partido::with(['local', 'visitante'])
            ->where('estado', $estado)
            ->when($excluirIds?->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $excluirIds))
            ->orderBy('fecha', $direccion)
            ->get();
    }

    public function create()
    {
        $equipos = Equipo::orderBy('nombre')->get();

        return view('partidos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        Partido::create($this->validar($request));

        return redirect()->route('partidos.index')
            ->with('success', 'Partido registrado correctamente.');
    }

    public function edit(Partido $partido)
    {
        $equipos = Equipo::orderBy('nombre')->get();

        return view('partidos.edit', compact('partido', 'equipos'));
    }

    public function update(Request $request, Partido $partido)
    {
        $partido->update($this->validar($request));

        return redirect()->route('partidos.index')
            ->with('success', 'Partido actualizado correctamente.');
    }

    public function destroy(Partido $partido)
    {
        $partido->delete();

        return redirect()->route('partidos.index')
            ->with('success', 'Partido eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        $estado = $request->input('estado');
        $requiereMarcador = in_array($estado, ['en_juego', 'finalizado'], true);
        $esFinalizado = $estado === 'finalizado';

        $data = $request->validate([
            'equipo_local_id'     => ['required', 'exists:equipos,id'],
            'equipo_visitante_id' => ['required', 'exists:equipos,id', 'different:equipo_local_id'],
            'fecha'               => ['required', 'date'],
            'estado'              => ['required', Rule::in(Partido::ESTADOS)],
            'puntos_local'        => [Rule::requiredIf($requiereMarcador), 'nullable', 'integer', 'min:0', 'max:300'],
            'puntos_visitante'    => [
                Rule::requiredIf($requiereMarcador), 'nullable', 'integer', 'min:0', 'max:300',
                Rule::when($esFinalizado, ['different:puntos_local']),
            ],
        ], [
            'equipo_visitante_id.different' => 'El equipo visitante debe ser distinto al local.',
            'puntos_local.required'         => 'Ingresa los puntos del equipo local.',
            'puntos_visitante.required'     => 'Ingresa los puntos del equipo visitante.',
            'puntos_visitante.different'    => 'En básquetbol no hay empates: los puntos deben ser distintos.',
        ]);

        if ($data['estado'] === 'programado') {
            $data['puntos_local'] = null;
            $data['puntos_visitante'] = null;
        }

        return $data;
    }
}