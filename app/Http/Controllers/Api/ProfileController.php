<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Operación Crítica: Autodestrucción segura de cuenta.
     * DELETE /api/profile/destroy
     */
    public function destroyAccount(Request $request)
    {
        // 1. Validar estrictamente que envíen la clave actual
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Es obligatorio ingresar tu contraseña para confirmar esta acción crítica.'
        ]);

        $user = $request->user();

        // 2. Control de Seguridad de Back: Verificar Hash de Contraseña
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['La contraseña ingresada es incorrecta. Confirmación de identidad fallida.']
            ]);
        }

        // 3. Limpieza de Datos Relacionados (Evitar registros huérfanos)
        // Eliminamos físicamente todas sus notas (incluso las de la papelera)
        $user->notes()->withTrashed()->forceDelete();

        // 4. Revocar accesos activos inmediatos
        $user->tokens()->delete();

        // 5. Borrado físico del perfil de usuario
        $user->delete();

        return response()->json([
            'message' => 'Tu cuenta y todos tus datos asociados han sido purgados permanentemente de nuestros servidores.'
        ], 200);
    }
}