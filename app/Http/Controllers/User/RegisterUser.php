<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\RegisterUser as RegisterUserRequest;

use App\Models\User\Users_pv;
use App\Repositories\Permissions\UserPermissions;

class RegisterUser extends Controller
{

    // permisos para poder registrar usuarios
    const PERMISOS = ['ADMIN', 'USUARIOS.GESTIONAR'];

    public function registerUser(RegisterUserRequest $request)
    {

        $permisos = UserPermissions::getUserPermissions($request->user()->id);
        if (!$permisos) {
            return response()->json([
                'message' => 'No se encontraron permisos en la cuenta.',
                'permisos' => $permisos
            ], 400);
        }

        $permission = false;
        foreach($permisos as $permiso) {
            if (in_array(mb_strtoupper($permiso), self::PERMISOS)) {
                $permission = true;
                break;
            }
        }

        if (!$permission) {
            return response()->json([
                'message' => 'No tienes persmisos para registar usuarios.',
                'permisos' => $permisos
            ], 400);
        }

        $data = $request->validated();

        $hashedPassword = Hash::make($data['password'], [
            'rounds' => 12
        ]);

        try {
            unset($data['password']);

            $user = Users_pv::create([
                ...$data,
                'password_hash' => $hashedPassword,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al registrar el usuario',
                'error' => $e->getMessage()
            ], 500);
        }

        return response()->json([
            'message' => 'Usuario registrado exitosamente',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone' => $user->phone,
                'address' => $user->address,
                'image_url' => $user->image_url,
                'is_active' => $user->is_active,
                'warehouse_id' => $user->warehouse_id,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at
            ]
        ], 201);
    }
}
