<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Contactos de proveedores (nombres y datos ficticios).
 */
class ProviderContacts extends Seeder
{
    /** [proveedor, nombre, rol, teléfono, es principal] */
    private const CONTACTS = [
        ['Grupo Bimbo', 'Ricardo Morales Peña', 'vendedor de ruta', '33 1001 2001', true],
        ['Grupo Bimbo', 'Laura Castillo Ruiz', 'cobranza', '33 1001 2002', false],
        ['Sabritas (PepsiCo)', 'Fernando Aguilar Díaz', 'vendedor de ruta', '33 1001 2003', true],
        ['Coca-Cola FEMSA', 'Miguel Ángel Ortiz Luna', 'preventa', '33 1001 2004', true],
        ['Coca-Cola FEMSA', 'Sofía Navarro Gil', 'atención a clientes', '33 1001 2005', false],
        ['GEPP', 'Arturo Medina Flores', 'preventa', '33 1001 2006', true],
        ['Grupo Lala', 'Jorge Ramírez Vega', 'vendedor de ruta', '33 1001 2007', true],
        ['Alpura', 'Carmen Delgado Ríos', 'vendedor de ruta', '33 1001 2008', true],
        ['Danone de México', 'Héctor Salazar Cruz', 'vendedor de ruta', '33 1001 2009', true],
        ['Grupo Modelo', 'Óscar Jiménez Ponce', 'preventa', '33 1001 2010', true],
        ['Heineken México', 'Raúl Herrera Campos', 'preventa', '33 1001 2011', true],
        ['Nestlé México', 'Patricia Romero Silva', 'ventas', '33 1001 2012', true],
        ['Sigma Alimentos', 'Eduardo Cárdenas Mora', 'vendedor de ruta', '33 1001 2013', true],
        ['Grupo Herdez', 'Gabriela Fuentes Reyes', 'ventas', '33 1001 2014', true],
        ['La Costeña', 'Alejandro Pineda Soto', 'ventas', '33 1001 2015', true],
        ['Unilever de México', 'Verónica Ibarra León', 'ventas', '33 1001 2016', true],
        ['Procter & Gamble', 'Daniel Estrada Rojas', 'ventas', '33 1001 2017', true],
        ['Colgate-Palmolive', 'Mónica Vargas Núñez', 'ventas', '33 1001 2018', true],
        ['Kimberly-Clark de México', 'Luis Alberto Mendoza Paz', 'ventas', '33 1001 2019', true],
        ['Alen del Norte', 'Claudia Guerrero Lara', 'ventas', '33 1001 2020', true],
        ['Kellanova', 'Roberto Sandoval Ávila', 'ventas', '33 1001 2021', true],
        ['Comercializadora de Carnes de Occidente', 'Javier Rosales Mejía', 'ventas', '33 1001 2022', true],
        ['Nadro', 'Adriana Solís Bravo', 'ventas', '33 1001 2023', true],
        ['Abarrotera Mayorista de Occidente', 'Enrique Domínguez Tapia', 'mostrador', '33 1001 2024', true],
        ['Abarrotera Mayorista de Occidente', 'Rosa María Cervantes Gallegos', 'cobranza', '33 1001 2025', false],
        ['Frutas y Legumbres El Abasto', 'María Guadalupe Ramírez Torres', 'dueña', '33 1001 2026', true],
        ['Cremería Los Altos', 'José Luis Hernández Gómez', 'dueño', '378 100 2027', true],
        ['Tortillería La Guadalupana', 'Ana Patricia López Sánchez', 'dueña', '33 1001 2028', true],
        ['Fábrica de Hielo Cristal', 'Pedro Zúñiga Ochoa', 'repartidor', '33 1001 2029', true],
    ];

    public function run(): void
    {
        $providers = DB::table('providers')->pluck('id', 'name');

        $rows = array_map(function ($c) use ($providers) {
            $user = strtolower(explode(' ', $this->ascii($c[1]))[0] . '.' . explode(' ', $this->ascii($c[1]))[1]);

            return [
                'providers_id' => $providers[$c[0]],
                'name' => $c[1],
                'role' => $c[2],
                'phone' => $c[3],
                'email' => $user . '@example.com',
                'is_primary' => $c[4],
            ];
        }, self::CONTACTS);

        DB::table('providers_contacts')->insert($rows);
    }

    private function ascii(string $s): string
    {
        return strtr($s, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U', 'ñ' => 'n', 'Ñ' => 'N']);
    }
}
