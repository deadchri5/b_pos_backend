<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Brands extends Seeder
{
    /**
     * Marcas comunes en una tienda de abarrotes en México.
     * Formato: [nombre, ISO del país de origen, descripción]
     */
    private const BRANDS = [
        ['Genérico', 'MX', 'Productos a granel o sin marca (frutas, verduras, quesos, tortillas, huevo).'],

        // Bebidas
        ['Coca-Cola', 'US', 'Refrescos de cola y sabores.'],
        ['Pepsi', 'US', 'Refrescos de cola.'],
        ['Bonafont', 'MX', 'Agua natural embotellada.'],
        ['Peñafiel', 'MX', 'Agua mineral y refrescos de sabor.'],
        ['Jumex', 'MX', 'Jugos y néctares.'],
        ['Del Valle', 'MX', 'Jugos, néctares y bebidas de fruta.'],
        ['Electrolit', 'MX', 'Suero oral para rehidratación.'],
        ['Gatorade', 'US', 'Bebidas isotónicas.'],
        ['Corona', 'MX', 'Cerveza clara tipo pilsner.'],
        ['Victoria', 'MX', 'Cerveza tipo Viena.'],
        ['Tecate', 'MX', 'Cerveza clara.'],
        ['Indio', 'MX', 'Cerveza oscura.'],

        // Lácteos
        ['Nestlé', 'CH', 'Alimentos, lácteos y chocolates.'],
        ['Lala', 'MX', 'Leche, crema, yogurt y derivados lácteos.'],
        ['Alpura', 'MX', 'Leche y derivados lácteos.'],
        ['Danone', 'FR', 'Yogurt y productos lácteos fermentados.'],

        // Panadería, galletas y botanas
        ['Bimbo', 'MX', 'Pan de caja y pan empacado.'],
        ['Marinela', 'MX', 'Pastelitos y galletas.'],
        ['Gamesa', 'MX', 'Galletas dulces y saladas.'],
        ['Barcel', 'MX', 'Botanas y frituras.'],
        ['Sabritas', 'MX', 'Papas fritas y botanas.'],
        ['Ruffles', 'US', 'Papas fritas onduladas.'],
        ['Takis', 'MX', 'Tortillas enrolladas picantes.'],
        ['Ricolino', 'MX', 'Dulces y chocolates.'],
        ['De la Rosa', 'MX', 'Mazapanes y dulces tradicionales.'],
        ['Carlos V', 'MX', 'Chocolate de leche.'],
        ['Abuelita', 'MX', 'Chocolate de mesa.'],

        // Abarrotes
        ['Herdez', 'MX', 'Salsas, purés y conservas.'],
        ['La Costeña', 'MX', 'Chiles en lata, frijoles y conservas.'],
        ['Del Monte', 'US', 'Catsup, verduras y frutas en conserva.'],
        ['Clemente Jacques', 'MX', 'Chiles, salsas y mermeladas.'],
        ['San Marcos', 'MX', 'Chiles en conserva.'],
        ['Valentina', 'MX', 'Salsa picante.'],
        ['Tajín', 'MX', 'Polvo de chile con limón.'],
        ['Doña María', 'MX', 'Mole y nopalitos.'],
        ['Knorr', 'DE', 'Consomés, caldos y sopas.'],
        ['Maggi', 'CH', 'Jugo sazonador y consomés.'],
        ['McCormick', 'US', 'Mayonesa, mostaza y especias.'],
        ['La Moderna', 'MX', 'Pastas y fideos.'],
        ['Verde Valle', 'MX', 'Arroz, frijol y semillas.'],
        ['La Sierra', 'MX', 'Frijoles refritos.'],
        ['Isadora', 'MX', 'Frijoles refritos en bolsa.'],
        ['Maseca', 'MX', 'Harina de maíz nixtamalizado.'],
        ['Zulka', 'MX', 'Azúcar morena y estándar.'],
        ['Mazola', 'US', 'Aceite de maíz.'],
        ['Capullo', 'MX', 'Aceite de canola.'],
        ['Nutrioli', 'MX', 'Aceite de soya.'],
        ['Dolores', 'MX', 'Atún enlatado.'],
        ['Tuny', 'MX', 'Atún enlatado.'],
        ['Maruchan', 'JP', 'Sopas instantáneas.'],

        // Desayuno y café
        ['Nescafé', 'CH', 'Café soluble.'],
        ['Folgers', 'US', 'Café molido.'],
        ['Sello Rojo', 'MX', 'Café molido.'],
        ['Kellogg\'s', 'US', 'Cereales para desayuno.'],
        ['Zucaritas', 'US', 'Cereal de hojuelas azucaradas.'],
        ['Quaker', 'US', 'Avena y cereales.'],

        // Carnes y congelados
        ['Fud', 'MX', 'Salchichas, jamón y carnes frías.'],
        ['San Rafael', 'MX', 'Jamones y carnes frías premium.'],
        ['Sukarne', 'MX', 'Carne de res.'],
        ['Pilgrim\'s', 'US', 'Pollo fresco y congelado.'],
        ['Holanda', 'MX', 'Helados y paletas.'],
        ['Great Value', 'US', 'Marca propia de Walmart.'],

        // Limpieza
        ['Ariel', 'US', 'Detergente para ropa.'],
        ['Ace', 'US', 'Detergente para ropa.'],
        ['Roma', 'MX', 'Detergente en polvo.'],
        ['Suavitel', 'MX', 'Suavizante de telas.'],
        ['Downy', 'US', 'Suavizante de telas.'],
        ['Pinol', 'MX', 'Limpiador de pino.'],
        ['Cloralex', 'MX', 'Blanqueador con cloro.'],
        ['Fabuloso', 'US', 'Limpiador multiusos aromático.'],

        // Higiene personal
        ['Pétalo', 'MX', 'Papel higiénico y servilletas.'],
        ['Kleenex', 'US', 'Pañuelos desechables.'],
        ['Colgate', 'US', 'Pasta y cepillos dentales.'],
        ['Oral-B', 'US', 'Cepillos dentales.'],
        ['Pantene', 'US', 'Shampoo y acondicionador.'],
        ['Head & Shoulders', 'US', 'Shampoo anticaspa.'],
        ['Dove', 'US', 'Jabón y cuidado personal.'],
        ['Rexona', 'AU', 'Desodorantes y antitranspirantes.'],
        ['Gillette', 'US', 'Rastrillos y cuidado para afeitar.'],
        ['Huggies', 'US', 'Pañales y toallitas húmedas.'],
        ['Pampers', 'US', 'Pañales.'],

        // Farmacia
        ['Curitas', 'US', 'Vendas adhesivas.'],
        ['Tempra', 'MX', 'Paracetamol.'],
        ['Aspirina', 'DE', 'Ácido acetilsalicílico.'],
    ];

    public function run(): void
    {
        $countries = DB::table('country')->pluck('id', 'iso_code');

        $rows = array_map(fn ($b) => [
            'name' => $b[0],
            'slug' => Str::slug($b[0]),
            'description' => $b[2],
            'country' => $b[1],
            'country_id' => $countries[$b[1]] ?? null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ], self::BRANDS);

        DB::table('brands')->insert($rows);
    }
}
