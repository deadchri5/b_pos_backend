<?php

namespace App\Repositories\Permissions;

use Illuminate\Support\Facades\DB;

class UserPermissions
{

    /**
     * Retorna un arreglo con los permisos del usuario
     * @param $user_id - id del usuario
     */
    public static function getUserPermissions(int $user_id)
    {

        $permisos = DB::table('users_pv as up')
            ->join('user_permissions as up2', 'up.id', '=', 'up2.user_id')
            ->join('permissions as p', 'up2.permission_id', '=', 'p.id')
            ->where('up.id', $user_id)
            ->pluck('p.name');

        if (!$permisos) {
            return null;
        }

        return $permisos;

    }
}
