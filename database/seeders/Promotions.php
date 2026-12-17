<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Promociones típicas de tienda de abarrotes.
 * Requiere las migraciones 2026_12_08_* (promotions extendida + promotion_items).
 */
class Promotions extends Seeder
{
    public function run(): void
    {
        $today = now()->startOfDay();

        $promotions = [
            [
                'promo' => [
                    'name' => '2x1 en Maruchan',
                    'description' => 'Llévate 2 sopas Maruchan y paga solo 1.',
                    'type' => 'buy_x_get_y',
                    'take_quantity' => 2,
                    'pay_quantity' => 1,
                    'applies_to' => 'products',
                    'start_date' => $today->copy()->startOfMonth(),
                    'end_date' => $today->copy()->endOfMonth(),
                    'priority' => 10,
                ],
                'products' => ['Maruchan Camarón con Chile 64 g', 'Maruchan Pollo 64 g'],
            ],
            [
                'promo' => [
                    'name' => 'Coca-Cola 600 ml a $18',
                    'description' => 'Precio especial en Coca-Cola de 600 ml.',
                    'type' => 'fixed_price',
                    'discount_value' => 18.00,
                    'applies_to' => 'products',
                    'start_date' => $today->copy(),
                    'end_date' => $today->copy()->addDays(14),
                    'priority' => 10,
                ],
                'products' => ['Coca-Cola 600 ml', 'Coca-Cola Sin Azúcar 600 ml'],
            ],
            [
                'promo' => [
                    'name' => '10% en Lácteos',
                    'description' => 'Descuento del 10% en todo el departamento de lácteos.',
                    'type' => 'percentage',
                    'discount_value' => 10,
                    'applies_to' => 'departments',
                    'start_date' => $today->copy(),
                    'end_date' => $today->copy()->addDays(7),
                    'priority' => 5,
                ],
                'departments' => ['Lácteos'],
            ],
            [
                'promo' => [
                    'name' => '15% en Frutas y Verduras',
                    'description' => '15% de descuento en frutas y verduras (tope de $100 por ticket).',
                    'type' => 'percentage',
                    'discount_value' => 15,
                    'max_discount_amount' => 100,
                    'applies_to' => 'departments',
                    'start_date' => $today->copy()->startOfMonth(),
                    'end_date' => $today->copy()->addMonths(3)->endOfMonth(),
                    'priority' => 5,
                ],
                'departments' => ['Frutas y Verduras'],
            ],
            [
                'promo' => [
                    'name' => '3x2 en Botanas Sabritas',
                    'description' => 'Llévate 3 bolsas de Sabritas o Ruffles y paga 2.',
                    'type' => 'buy_x_get_y',
                    'take_quantity' => 3,
                    'pay_quantity' => 2,
                    'applies_to' => 'brands',
                    'start_date' => $today->copy(),
                    'end_date' => $today->copy()->addDays(21),
                    'priority' => 8,
                ],
                'brands' => ['Sabritas', 'Ruffles'],
            ],
            [
                'promo' => [
                    'name' => '$5 de descuento en detergentes',
                    'description' => '$5 menos por pieza en detergentes para ropa.',
                    'type' => 'fixed_amount',
                    'discount_value' => 5,
                    'applies_to' => 'categories',
                    'start_date' => $today->copy(),
                    'end_date' => $today->copy()->addDays(30),
                    'priority' => 3,
                ],
                'categories' => ['Detergente'],
            ],
            [
                'promo' => [
                    'name' => 'Cupón NAVIDAD26',
                    'description' => '$30 de descuento en compras de $400 o más.',
                    'code' => 'NAVIDAD26',
                    'type' => 'fixed_amount',
                    'discount_value' => 30,
                    'min_purchase_amount' => 400,
                    'max_uses' => 200,
                    'applies_to' => 'all',
                    'is_combinable' => true,
                    'start_date' => '2026-12-01',
                    'end_date' => '2026-12-31',
                    'priority' => 1,
                ],
            ],
            [
                'promo' => [
                    'name' => 'Promo Buen Fin cervezas',
                    'description' => '12% en cerveza (promoción vencida, sirve para probar filtros).',
                    'type' => 'percentage',
                    'discount_value' => 12,
                    'applies_to' => 'categories',
                    'start_date' => '2026-11-13',
                    'end_date' => '2026-11-16',
                    'is_active' => false,
                    'priority' => 5,
                ],
                'categories' => ['Cerveza'],
            ],
        ];

        $lookups = [
            'products' => ['product_id', DB::table('products')->pluck('id', 'name')],
            'categories' => ['category_id', DB::table('categories')->pluck('id', 'name')],
            'brands' => ['brand_id', DB::table('brands')->pluck('id', 'name')],
            'departments' => ['department_id', DB::table('departments')->pluck('id', 'name')],
        ];

        foreach ($promotions as $p) {
            $promotionId = DB::table('promotions')->insertGetId($p['promo'] + [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($lookups as $key => [$column, $ids]) {
                foreach ($p[$key] ?? [] as $name) {
                    DB::table('promotion_items')->insert([
                        'promotion_id' => $promotionId,
                        $column => $ids[$name] ?? throw new \RuntimeException("No encontrado en {$key}: {$name}"),
                    ]);
                }
            }
        }
    }
}
