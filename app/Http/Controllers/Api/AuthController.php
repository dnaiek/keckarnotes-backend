<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validaciones estrictas a nivel de API
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', // Evita correos duplicados
            'password' => 'required|string|min:6|confirmed', // Exige el campo password_confirmation en el frontend
        ]);

        // 2. Crear el usuario en la base de datos SQLite
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Encriptación obligatoria
        ]);

        // 3. Login automático: Generamos el token de Sanctum de inmediato
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Respuesta estructurada que tu AuthContext del frontend ya sabe leer
        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    // INICIAR SESIÓN (POST /api/login)
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Buscamos si el email existe en la base de datos
        $user = User::where('email', $validated['email'])->first();

        // Validamos si el usuario existe y si la contraseña coincide (Hash::check desescripta y compara seguro)
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401); // 401 significa No Autorizado
        }

        // Si pasa la prueba, generamos un nuevo token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login correcto',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    // CERRAR SESIÓN (POST /api/logout)
    public function logout(Request $request)
    {
        // Eliminamos el token que el usuario usó para hacer esta petición
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente y token destruido.'
        ], 200);
    }
}