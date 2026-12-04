<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Docentes y estudiantes no pueden gestionar usuarios
    private function soloAdmin()
    {
        abort_if(in_array(auth()->user()->rol, ['docente', 'estudiante']), 403);
    }

    // El admin solo toca usuarios de su institución
    private function verificarUsuario(User $usuario)
    {
        $this->soloAdmin();
        abort_unless($usuario->id_institucion == auth()->user()->id_institucion, 403);
    }

    public function index()
    {
        $this->soloAdmin();
        $id = auth()->user()->id_institucion;

        $estudiantes = User::where('rol', 'estudiante')->where('id_institucion', $id)->get();
        $docentes = User::where('rol', 'docente')->where('id_institucion', $id)->get();

        return view('usuarios.index', compact('estudiantes', 'docentes'));
    }

    public function create()
    {
        $this->soloAdmin();
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $this->soloAdmin();

        $data = $request->validate([
            'nombre'     => 'required|string|max:100',
            'apellido'   => 'required|string|max:100',
            'contrasena' => 'required|string|min:4',
            'rol'        => 'required|in:estudiante,docente',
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
        $data['id_institucion'] = auth()->user()->id_institucion;

        User::create($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado. Correo: ' . $email);
    }

    public function edit(User $usuario)
    {
        $this->verificarUsuario($usuario);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $this->verificarUsuario($usuario);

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
        $this->verificarUsuario($usuario);

        try {
            $usuario->delete();
        } catch (QueryException $e) {
            return redirect()->route('usuarios.index')
                ->with('success', 'No se puede eliminar: este usuario tiene registros.');
        }

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado.');
    }
}