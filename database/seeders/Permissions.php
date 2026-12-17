<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Permissions extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['admin', 'sistema', 'Acceso total al sistema'],

            ['ventas.ver', 'ventas', 'Ver ventas'],
            ['ventas.crear', 'ventas', 'Registrar ventas'],
            ['ventas.cancelar', 'ventas', 'Cancelar ventas'],
            ['ventas.descuentos', 'ventas', 'Aplicar descuentos'],

            ['caja.abrir', 'caja', 'Abrir caja'],
            ['caja.cerrar', 'caja', 'Realizar corte de caja'],

            ['productos.ver', 'productos', 'Ver productos'],
            ['productos.crear', 'productos', 'Crear productos'],
            ['productos.editar', 'productos', 'Editar productos y precios'],
            ['productos.eliminar', 'productos', 'Eliminar productos'],

            ['inventario.ver', 'inventario', 'Ver existencias'],
            ['inventario.ajustar', 'inventario', 'Ajustar stock y registrar mermas'],

            ['compras.ver', 'compras', 'Ver compras'],
            ['compras.crear', 'compras', 'Registrar compras'],

            ['proveedores.ver', 'proveedores', 'Ver proveedores'],
            ['proveedores.gestionar', 'proveedores', 'Crear, editar proveedores y registrar pagos'],

            ['clientes.ver', 'clientes', 'Ver clientes'],
            ['clientes.gestionar', 'clientes', 'Crear y editar clientes'],

            ['promociones.gestionar', 'promociones', 'Crear y editar promociones'],

            ['reportes.ver', 'reportes', 'Ver reportes'],

            ['usuarios.ver', 'usuarios', 'Ver usuarios'],
            ['usuarios.gestionar', 'usuarios', 'Crear, editar usuarios y asignar permisos'],
        ];

        DB::table('permissions')->insert(array_map(fn ($p) => [
            'name' => $p[0],
            'module' => $p[1],
            'description' => $p[2],
        ], $permissions));
    }
}
