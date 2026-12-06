<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PerfilControlador extends Controller
{

    public function obtenerPerfil()
    {
        $usuario = Auth::user();
        return response()->json($usuario);
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = Auth::user();

        $request->validate([
            'nombres' => 'sometimes|required|string|max:255',
            'apellido_p' => 'sometimes|required|string|max:255',
            'apellido_m' => 'nullable|string|max:255',
            'correo' => 'sometimes|required|email|unique:usuarios,correo,' . $usuario->_id . ',_id',
            'password' => 'nullable|string|min:8|confirmed',
            'cedula' => 'nullable|string',
            'tipo_cedula' => 'nullable|string',
            'peso_kg' => 'nullable|numeric|min:20|max:350',
            'pesoKg' => 'nullable|numeric|min:20|max:350',
            'altura_metros' => 'nullable|numeric|min:0.5|max:2.6',
            'alturaMetros' => 'nullable|numeric|min:0.5|max:2.6',
            'edad' => 'nullable|integer|min:5|max:120',
            'meta_calorica' => 'nullable|numeric|min:800|max:8000',
            'metaCalorica' => 'nullable|numeric|min:800|max:8000',
        ]);

        if ($request->filled('nombres') || $request->filled('apellido_p')) {
            $nombreActual = is_array($usuario->nombre) ? $usuario->nombre : [];
            $usuario->nombre = [
                'nombres' => $request->input('nombres', $nombreActual['nombres'] ?? ''),
                'apellido_p' => $request->input('apellido_p', $nombreActual['apellido_p'] ?? ''),
                'apellido_m' => $request->input('apellido_m', $nombreActual['apellido_m'] ?? ''),
            ];
        }

        if ($request->filled('correo')) {
            $usuario->correo = strtolower(trim($request->correo));
        }

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        if ($usuario->rol === 'nutriologo') {
            if ($request->has('cedula')) {
                $usuario->cedula = $request->cedula;
            }
            if ($request->has('tipo_cedula')) {
                $usuario->tipo_cedula = $request->tipo_cedula;
            }
        }
        if ($usuario->rol === 'paciente' && $request->filled('tipo_paciente')) {
            $usuario->tipo_paciente = $request->tipo_paciente;
        }

        if ($request->filled('peso_kg') || $request->filled('pesoKg')) {
            $usuario->peso_kg = round((float) ($request->peso_kg ?? $request->pesoKg), 1);
        }
        if ($request->filled('altura_metros') || $request->filled('alturaMetros')) {
            $usuario->altura_metros = round((float) ($request->altura_metros ?? $request->alturaMetros), 2);
        }
        if ($request->filled('edad')) {
            $usuario->edad = (int) $request->edad;
        }
        if ($request->filled('meta_calorica') || $request->filled('metaCalorica')) {
            $usuario->meta_calorica = (int) ($request->meta_calorica ?? $request->metaCalorica);
        }
        if ($request->has('historial_peso') || $request->has('historialPeso')) {
            $usuario->historial_peso = $request->historial_peso ?? $request->historialPeso;
        }
        if ($request->has('medidas')) {
            $usuario->medidas = $request->medidas;
        }
        if ($request->has('alergias')) {
            $usuario->alergias = $request->alergias;
        }
        if ($request->has('dieta_asignada') || $request->has('dietaAsignada')) {
            $usuario->dieta_asignada = $request->dieta_asignada ?? $request->dietaAsignada;
        }

        $usuario->save();

        return response()->json([
            'mensaje' => 'Perfil actualizado correctamente',
            'usuario' => $usuario->fresh()
        ]);
    }

    public function actualizarIdentificacion(Request $request)
    {
        $usuario = Auth::user();

        $request->validate([
            'ine_frente' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ine_reverso' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('ine_frente')) {
            if ($usuario->ine_frente) {
                Storage::disk('public')->delete($usuario->ine_frente);
            }
            $usuario->ine_frente = $request->file('ine_frente')->store('identificaciones', 'public');
        }

        if ($request->hasFile('ine_reverso')) {
            if ($usuario->ine_reverso) {
                Storage::disk('public')->delete($usuario->ine_reverso);
            }
            $usuario->ine_reverso = $request->file('ine_reverso')->store('identificaciones', 'public');
        }

        $usuario->save();

        return response()->json([
            'mensaje' => 'Identificación actualizada correctamente',
            'usuario' => $usuario
        ]);
    }
}
