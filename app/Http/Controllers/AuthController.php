<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Institucion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesa el login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'contrasena' => ['required'],
        ]);

        $usuario = User::where('email', $credentials['email'])->first();

        if (! $usuario || $credentials['contrasena'] !== $usuario->contrasena) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ]);
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Muestra el formulario de registro
    public function showRegister()
    {
        $instituciones = Institucion::all();
        return view('auth.register', compact('instituciones'));
    }

    // Procesa el registro
    public function register(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'contrasena' => ['required', 'string', 'min:4'],
            'rol' => ['required', 'in:estudiante,docente,administrador'],
            'id_institucion' => ['required', 'exists:instituciones,id_institucion'],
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

        $usuario = User::create($data);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Cierra sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}