<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use Illuminate\Http\Request;

class ControladorConsulta extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user();

        // Filtrar solo las consultas del usuario autenticado
        $consultas = Consulta::where('id_usuario', $usuario->_id)
            ->orWhere('usuario_cliente.id_usuario', $usuario->_id)
            ->orderBy('fecha_hora', 'desc')
            ->get();
        return response()->json($consultas);
    }

    public function store(Request $request)
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'usuario_cliente' => 'nullable|array',
            'nutriologo'      => 'nullable|array',
            'fecha_hora'      => 'required',
            'tipo'            => 'required|string',
            'estatus'         => 'required|string',
        ]);

        // Asegurar que el id_usuario sea el del usuario autenticado
        $datosParaCrear = $request->all();
        $datosParaCrear['id_usuario'] = $usuario->_id;

        // Si viene un nutriólogo en el request, guardamos también su id_nutriologo
        if ($request->has('nutriologo') && isset($request->nutriologo['id_usuario'])) {
            $datosParaCrear['id_nutriologo'] = $request->nutriologo['id_usuario'];
        }

        $consulta = Consulta::create($datosParaCrear);

        return response()->json($consulta, 201);
    }

    public function show($id)
    {
        $consulta = Consulta::findOrFail($id);
        return response()->json($consulta);
    }

    public function update(Request $request, $id)
    {
        $consulta = Consulta::findOrFail($id);
        $consulta->update($request->all());
        return response()->json($consulta);
    }

    public function destroy($id)
    {
        Consulta::destroy($id);
        return response()->json(['mensaje' => 'Consulta eliminada']);
    }

    public function porUsuario($usuarioId)
    {
        $consultas = Consulta::where('id_usuario', $usuarioId)
            ->orWhere('usuario_cliente.id_usuario', $usuarioId)
            ->get();

        return response()->json($consultas);
    }
}
