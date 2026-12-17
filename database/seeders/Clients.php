<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Clientes. "Público General" debe existir: el procedimiento registrar_venta lo usa
 * cuando la venta no trae cliente. El resto son clientes frecuentes ficticios
 * (los típicos "de la cuadra" a los que se les fía o se les hace descuento).
 */
class Clients extends Seeder
{
    public function run(): void
    {
        DB::table('clients')->insert([
            ['name' => 'Público General', 'contact_info' => null, 'email' => null, 'phone_number' => null, 'address' => null, 'date_of_birth' => null],
            ['name' => 'Doña Lupita Hernández', 'contact_info' => 'Vecina, compra diario por la mañana. Tiene cuenta de fiado.', 'email' => null, 'phone_number' => '33 2001 3001', 'address' => 'C. Ciruelo 1340, Del Fresno, Guadalajara, Jal.', 'date_of_birth' => '1962-12-12'],
            ['name' => 'Don Chuy Martínez', 'contact_info' => 'Paga quincenal.', 'email' => null, 'phone_number' => '33 2001 3002', 'address' => 'C. Nogal 1288, Del Fresno, Guadalajara, Jal.', 'date_of_birth' => '1958-06-24'],
            ['name' => 'Taquería El Güero', 'contact_info' => 'Negocio. Compra tortilla, refrescos y verdura por mayoreo.', 'email' => 'taqueria.elguero@example.com', 'phone_number' => '33 2001 3003', 'address' => 'Av. Topacio 2650, Bosques de la Victoria, Guadalajara, Jal.', 'date_of_birth' => null],
            ['name' => 'Fonda Doña Mary', 'contact_info' => 'Negocio. Pedido semanal de abarrotes.', 'email' => 'fonda.donamary@example.com', 'phone_number' => '33 2001 3004', 'address' => 'C. Ámbar 1520, Bosques de la Victoria, Guadalajara, Jal.', 'date_of_birth' => null],
            ['name' => 'Carlos Ruiz Pérez', 'contact_info' => null, 'email' => 'carlos.ruiz@example.com', 'phone_number' => '33 2001 3005', 'address' => 'C. Granate 2711, Bosques de la Victoria, Guadalajara, Jal.', 'date_of_birth' => '1991-03-08'],
            ['name' => 'Mariana Torres López', 'contact_info' => 'Prefiere pagar con tarjeta.', 'email' => 'mariana.torres@example.com', 'phone_number' => '33 2001 3006', 'address' => 'C. Ciruelo 1402, Del Fresno, Guadalajara, Jal.', 'date_of_birth' => '1987-09-15'],
        ]);
    }
}
