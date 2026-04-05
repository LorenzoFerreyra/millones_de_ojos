<?php namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LegacyAuthController extends Controller
{
    public function login(Request $request)
    {
        $values = $request->only('email', 'password');

        if (!isset($values['email']) || !isset($values['password'])) {
            return response()->json([
                'ok' => false,
                'message' => 'Credenciales incompletas.'
            ], 422);
        }

        $user = \DB::table('usuario')
            ->select('id', 'Alias', 'Email', 'idPerfil')
            ->where('Email', $values['email'])
            ->where('Clave', md5($values['password']))
            ->first();

        if (!$user) {
            return response()->json([
                'ok' => false,
                'message' => 'Usuario o clave incorrectos.'
            ], 401);
        }

        return response()->json([
            'ok' => true,
            'user' => $user
        ]);
    }
}
