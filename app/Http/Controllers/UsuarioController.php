<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institucion;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuario = auth()->user();

        $estudiantes = User::where('rol', 'estudiante')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();

        $docentes = User::where('rol', 'docente')
            ->where('id_institucion', $usuario->id_institucion)
            ->get();

        return view('usuarios.index', compact('estudiantes', 'docentes'));
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $usuario = auth()->user();

        $data = $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'contrasena' => 'required|string|min:4',
            'rol'      => 'required|in:estudiante,docente',
        ]);

        $base = strtolower($data['nombre'] . '.' . $data['apellido']);
        $base = preg_replace('/[^a-z0-9.]/', '', $base);
        $email = $base . '@edutrack.edu.bo';

        $contador = 1;
        while (User::where('email', $email)->exists()) {
            $email = $base . $contador . '@edutrack.edu.bo';
            $contador++;
        }

        $data['email'] = $email;
        $data['id_institucion'] = $usuario->id_institucion;

        User::create($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado. Correo: ' . $email);
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'rol'      => 'required|in:estudiante,docente',
        ]);

        $usuario->update($request->only(['nombre', 'apellido', 'rol']));

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado.');
    }

    public function destroy(User $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado.');
    }
}