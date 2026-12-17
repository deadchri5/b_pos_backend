<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Catálogo base de una tienda de abarrotes en México + stock inicial por almacén.
 *
 * - SKU: mismo formato que CrearProductoService => {código depto}-{0001}
 * - UPC: códigos EAN-13 ficticios con prefijo 750 (México) y dígito verificador válido.
 *   No corresponden a los códigos reales de los productos.
 * - Precios aproximados en MXN.
 */
class Products extends Seeder
{
    /** Proveedor que surte cada marca */
    private const BRAND_PROVIDER = [
        'Bimbo' => 'Grupo Bimbo', 'Marinela' => 'Grupo Bimbo', 'Barcel' => 'Grupo Bimbo', 'Takis' => 'Grupo Bimbo', 'Ricolino' => 'Grupo Bimbo',
        'Sabritas' => 'Sabritas (PepsiCo)', 'Ruffles' => 'Sabritas (PepsiCo)', 'Gamesa' => 'Sabritas (PepsiCo)', 'Quaker' => 'Sabritas (PepsiCo)',
        'Coca-Cola' => 'Coca-Cola FEMSA', 'Del Valle' => 'Coca-Cola FEMSA',
        'Pepsi' => 'GEPP', 'Gatorade' => 'GEPP',
        'Lala' => 'Grupo Lala', 'Alpura' => 'Alpura',
        'Danone' => 'Danone de México', 'Bonafont' => 'Danone de México',
        'Corona' => 'Grupo Modelo', 'Victoria' => 'Grupo Modelo',
        'Tecate' => 'Heineken México', 'Indio' => 'Heineken México',
        'Nescafé' => 'Nestlé México', 'Carlos V' => 'Nestlé México', 'Abuelita' => 'Nestlé México', 'Maggi' => 'Nestlé México',
        'Fud' => 'Sigma Alimentos', 'San Rafael' => 'Sigma Alimentos',
        'Herdez' => 'Grupo Herdez', 'McCormick' => 'Grupo Herdez', 'Doña María' => 'Grupo Herdez', 'Del Monte' => 'Grupo Herdez',
        'La Costeña' => 'La Costeña',
        'Knorr' => 'Unilever de México', 'Dove' => 'Unilever de México', 'Rexona' => 'Unilever de México', 'Holanda' => 'Unilever de México',
        'Ariel' => 'Procter & Gamble', 'Downy' => 'Procter & Gamble', 'Pantene' => 'Procter & Gamble', 'Head & Shoulders' => 'Procter & Gamble',
        'Oral-B' => 'Procter & Gamble', 'Gillette' => 'Procter & Gamble',
        'Colgate' => 'Colgate-Palmolive', 'Fabuloso' => 'Colgate-Palmolive', 'Suavitel' => 'Colgate-Palmolive',
        'Pétalo' => 'Kimberly-Clark de México', 'Huggies' => 'Kimberly-Clark de México',
        'Pinol' => 'Alen del Norte', 'Cloralex' => 'Alen del Norte',
        'Kellogg\'s' => 'Kellanova', 'Zucaritas' => 'Kellanova',
        'Sukarne' => 'Comercializadora de Carnes de Occidente', 'Pilgrim\'s' => 'Comercializadora de Carnes de Occidente',
        'Tempra' => 'Nadro', 'Aspirina' => 'Nadro', 'Curitas' => 'Nadro',
    ];

    /** Proveedor para productos "Genérico" según categoría (el resto: Abarrotera) */
    private const GENERIC_PROVIDER = [
        'Frutas' => 'Frutas y Legumbres El Abasto',
        'Verduras' => 'Frutas y Legumbres El Abasto',
        'Quesos' => 'Cremería Los Altos',
        'Crema' => 'Cremería Los Altos',
        'Tortillas' => 'Tortillería La Guadalupana',
        'Hielo' => 'Fábrica de Hielo Cristal',
    ];

    private const DEFAULT_PROVIDER = 'Abarrotera Mayorista de Occidente';

    /** [nombre, descripción, precio, categoría, marca, unidad, stock almacén principal] */
    private const PRODUCTS = [
        // Bebidas
        ['Coca-Cola 600 ml', 'Refresco de cola, botella PET 600 ml', 20.00, 'Refrescos', 'Coca-Cola', 'UN', 96],
        ['Coca-Cola 2 L', 'Refresco de cola, botella PET 2 L', 38.00, 'Refrescos', 'Coca-Cola', 'UN', 48],
        ['Coca-Cola 3 L', 'Refresco de cola, botella PET 3 L', 49.00, 'Refrescos', 'Coca-Cola', 'UN', 30],
        ['Coca-Cola Sin Azúcar 600 ml', 'Refresco de cola sin azúcar, 600 ml', 20.00, 'Refrescos', 'Coca-Cola', 'UN', 36],
        ['Pepsi 2 L', 'Refresco de cola, botella PET 2 L', 33.00, 'Refrescos', 'Pepsi', 'UN', 24],
        ['Peñafiel Mineral 600 ml', 'Agua mineral, 600 ml', 17.00, 'Agua Embotellada', 'Peñafiel', 'UN', 24],
        ['Bonafont 1 L', 'Agua natural, 1 L', 14.00, 'Agua Embotellada', 'Bonafont', 'UN', 48],
        ['Bonafont 1.5 L', 'Agua natural, 1.5 L', 18.00, 'Agua Embotellada', 'Bonafont', 'UN', 36],
        ['Jumex Mango 1 L', 'Néctar de mango, 1 L', 31.00, 'Jugos', 'Jumex', 'UN', 18],
        ['Del Valle Naranja 1 L', 'Jugo de naranja, 1 L', 29.00, 'Jugos', 'Del Valle', 'UN', 18],
        ['Electrolit Fresa 625 ml', 'Suero oral sabor fresa, 625 ml', 25.00, 'Bebidas Isotónicas', 'Electrolit', 'UN', 24],
        ['Gatorade Lima-Limón 600 ml', 'Bebida isotónica, 600 ml', 24.00, 'Bebidas Isotónicas', 'Gatorade', 'UN', 24],
        ['Corona Extra 355 ml', 'Cerveza clara, botella 355 ml', 22.00, 'Cerveza', 'Corona', 'UN', 48],
        ['Victoria 355 ml', 'Cerveza tipo Viena, botella 355 ml', 21.00, 'Cerveza', 'Victoria', 'UN', 48],
        ['Tecate Light 473 ml', 'Cerveza clara, lata 473 ml', 26.00, 'Cerveza', 'Tecate', 'UN', 48],
        ['Indio 355 ml', 'Cerveza oscura, lata 355 ml', 21.00, 'Cerveza', 'Indio', 'UN', 24],

        // Lácteos
        ['Leche Lala Entera 1 L', 'Leche entera ultrapasteurizada, 1 L', 30.00, 'Leche', 'Lala', 'UN', 60],
        ['Leche Lala Deslactosada 1 L', 'Leche deslactosada, 1 L', 32.00, 'Leche', 'Lala', 'UN', 36],
        ['Leche Alpura Clásica 1 L', 'Leche entera, 1 L', 31.00, 'Leche', 'Alpura', 'UN', 36],
        ['Yogurt Danone Bebible Fresa 220 g', 'Yogurt bebible sabor fresa', 12.00, 'Yogurt', 'Danone', 'UN', 30],
        ['Crema Lala 450 ml', 'Crema ácida, 450 ml', 39.00, 'Crema', 'Lala', 'UN', 18],
        ['Queso Panela', 'Queso panela fresco de Los Altos, por kilo', 160.00, 'Quesos', 'Genérico', 'KG', 8],
        ['Queso Oaxaca', 'Queso Oaxaca de hebra, por kilo', 175.00, 'Quesos', 'Genérico', 'KG', 6],
        ['Crema de Rancho', 'Crema de rancho a granel, por kilo', 95.00, 'Crema', 'Genérico', 'KG', 5],

        // Panadería y galletas
        ['Pan Blanco Bimbo Grande 680 g', 'Pan de caja blanco', 52.00, 'Pan de Caja', 'Bimbo', 'UN', 15],
        ['Pan Integral Bimbo 620 g', 'Pan de caja integral', 56.00, 'Pan de Caja', 'Bimbo', 'UN', 10],
        ['Gansito Marinela', 'Pastelito relleno cubierto de chocolate', 20.00, 'Pan Dulce', 'Marinela', 'UN', 24],
        ['Pingüinos Marinela 2 pz', 'Pastelitos de chocolate con relleno', 25.00, 'Pan Dulce', 'Marinela', 'UN', 18],
        ['Tortilla de Maíz', 'Tortilla de maíz, por kilo', 26.00, 'Tortillas', 'Genérico', 'KG', 20],
        ['Galletas Marías Gamesa 170 g', 'Galletas Marías', 22.00, 'Galletas', 'Gamesa', 'UN', 20],
        ['Galletas Emperador Chocolate 109 g', 'Galletas sándwich de chocolate', 24.00, 'Galletas', 'Gamesa', 'UN', 20],

        // Botanas y dulces
        ['Sabritas Original 45 g', 'Papas fritas con sal', 21.00, 'Botanas', 'Sabritas', 'UN', 30],
        ['Ruffles Queso 50 g', 'Papas onduladas sabor queso', 22.00, 'Botanas', 'Ruffles', 'UN', 24],
        ['Takis Fuego 70 g', 'Tortilla enrollada sabor chile y limón', 22.00, 'Botanas', 'Takis', 'UN', 30],
        ['Runners Barcel 58 g', 'Botana de maíz picante', 19.00, 'Botanas', 'Barcel', 'UN', 20],
        ['Bubulubu Ricolino 35 g', 'Malvavisco con fresa cubierto de chocolate', 13.00, 'Chocolate', 'Ricolino', 'UN', 36],
        ['Carlos V 18 g', 'Chocolate con leche', 12.00, 'Chocolate', 'Carlos V', 'UN', 40],
        ['Mazapán De la Rosa 28 g', 'Mazapán de cacahuate', 8.00, 'Dulces', 'De la Rosa', 'UN', 50],

        // Abarrotes
        ['Arroz Verde Valle 900 g', 'Arroz súper extra', 36.00, 'Arroz', 'Verde Valle', 'UN', 24],
        ['Frijol Negro Verde Valle 900 g', 'Frijol negro seleccionado', 44.00, 'Frijoles', 'Verde Valle', 'UN', 24],
        ['Frijol Peruano a Granel', 'Frijol peruano, por kilo', 42.00, 'Frijoles', 'Genérico', 'KG', 25],
        ['Frijoles Refritos Isadora 430 g', 'Frijoles bayos refritos en bolsa', 26.00, 'Frijoles', 'Isadora', 'UN', 24],
        ['Azúcar Zulka Estándar 1 kg', 'Azúcar estándar', 38.00, 'Azúcar', 'Zulka', 'UN', 30],
        ['Sal de Mesa 1 kg', 'Sal refinada yodatada y fluorurada', 14.00, 'Sal', 'Genérico', 'UN', 20],
        ['Aceite Nutrioli 850 ml', 'Aceite puro de soya', 46.00, 'Aceite', 'Nutrioli', 'UN', 24],
        ['Aceite Capullo 840 ml', 'Aceite puro de canola', 54.00, 'Aceite', 'Capullo', 'UN', 18],
        ['Fideo La Moderna 200 g', 'Pasta para sopa, fideo', 11.00, 'Pasta', 'La Moderna', 'UN', 48],
        ['Spaghetti La Moderna 200 g', 'Pasta larga spaghetti', 12.00, 'Pasta', 'La Moderna', 'UN', 36],
        ['Maruchan Camarón con Chile 64 g', 'Sopa instantánea de camarón con chile, limón y habanero', 17.00, 'Sopas Instantáneas', 'Maruchan', 'UN', 48],
        ['Maruchan Pollo 64 g', 'Sopa instantánea sabor pollo', 17.00, 'Sopas Instantáneas', 'Maruchan', 'UN', 48],
        ['Atún Dolores en Agua 140 g', 'Atún aleta amarilla en agua', 27.00, 'Atún', 'Dolores', 'UN', 36],
        ['Atún Tuny en Aceite 140 g', 'Atún en aceite', 23.00, 'Atún', 'Tuny', 'UN', 24],
        ['Mayonesa McCormick 390 g', 'Mayonesa con jugo de limón', 49.00, 'Mayonesa', 'McCormick', 'UN', 18],
        ['Catsup Del Monte 380 g', 'Salsa catsup', 28.00, 'Catsup', 'Del Monte', 'UN', 18],
        ['Salsa Valentina 370 ml', 'Salsa picante etiqueta amarilla', 22.00, 'Salsas Picantes', 'Valentina', 'UN', 24],
        ['Salsa Casera Herdez 210 g', 'Salsa casera mexicana', 23.00, 'Salsas Picantes', 'Herdez', 'UN', 18],
        ['Tajín Clásico 142 g', 'Polvo de chile con limón y sal', 42.00, 'Especias', 'Tajín', 'UN', 12],
        ['Consomé Knorr Suiza 12 cubos', 'Consomé de pollo en cubos', 23.00, 'Especias', 'Knorr', 'UN', 24],
        ['Jugo Maggi 100 ml', 'Jugo sazonador', 32.00, 'Especias', 'Maggi', 'UN', 12],
        ['Chiles Jalapeños La Costeña 220 g', 'Chiles jalapeños en escabeche', 22.00, 'Chiles y Enlatados', 'La Costeña', 'UN', 24],
        ['Mole Doña María 235 g', 'Mole rojo en pasta', 49.00, 'Chiles y Enlatados', 'Doña María', 'UN', 12],
        ['Harina de Maíz Maseca 1 kg', 'Harina de maíz nixtamalizado', 26.00, 'Harina', 'Maseca', 'UN', 20],

        // Cereales, huevo y café
        ['Zucaritas 490 g', 'Cereal de hojuelas de maíz azucaradas', 72.00, 'Cereal', 'Zucaritas', 'UN', 10],
        ['Corn Flakes Kellogg\'s 500 g', 'Cereal de hojuelas de maíz', 64.00, 'Cereal', 'Kellogg\'s', 'UN', 10],
        ['Avena Quaker 400 g', 'Avena en hojuelas', 33.00, 'Avena', 'Quaker', 'UN', 15],
        ['Huevo Blanco', 'Huevo blanco, por kilo', 52.00, 'Huevos', 'Genérico', 'KG', 30],
        ['Huevo Blanco 18 pz', 'Huevo blanco, paquete de 18 piezas', 62.00, 'Huevos', 'Genérico', 'UN', 15],
        ['Nescafé Clásico 120 g', 'Café soluble', 98.00, 'Café', 'Nescafé', 'UN', 12],
        ['Café Sello Rojo 400 g', 'Café tostado y molido', 92.00, 'Café', 'Sello Rojo', 'UN', 8],
        ['Chocolate Abuelita 90 g', 'Chocolate de mesa, 1 tableta', 22.00, 'Café', 'Abuelita', 'UN', 15],

        // Carnes
        ['Salchicha Viena FUD 500 g', 'Salchicha de pavo y cerdo', 44.00, 'Carnes Frías', 'Fud', 'UN', 15],
        ['Jamón de Pavo FUD', 'Jamón de pavo rebanado, por kilo', 140.00, 'Carnes Frías', 'Fud', 'KG', 5],
        ['Jamón Virginia San Rafael', 'Jamón Virginia rebanado, por kilo', 210.00, 'Carnes Frías', 'San Rafael', 'KG', 3],
        ['Pechuga de Pollo', 'Pechuga de pollo sin hueso, por kilo', 125.00, 'Pollo', 'Pilgrim\'s', 'KG', 10],
        ['Bistec de Res', 'Bistec de res, por kilo', 225.00, 'Res', 'Sukarne', 'KG', 8],

        // Frutas y verduras
        ['Jitomate Saladet', 'Jitomate saladet, por kilo', 28.00, 'Verduras', 'Genérico', 'KG', 25],
        ['Cebolla Blanca', 'Cebolla blanca, por kilo', 30.00, 'Verduras', 'Genérico', 'KG', 20],
        ['Papa Blanca', 'Papa blanca, por kilo', 32.00, 'Verduras', 'Genérico', 'KG', 20],
        ['Chile Serrano', 'Chile serrano, por kilo', 45.00, 'Verduras', 'Genérico', 'KG', 5],
        ['Aguacate Hass', 'Aguacate Hass, por kilo', 70.00, 'Frutas', 'Genérico', 'KG', 12],
        ['Limón sin Semilla', 'Limón persa, por kilo', 35.00, 'Frutas', 'Genérico', 'KG', 15],
        ['Plátano Tabasco', 'Plátano Tabasco, por kilo', 22.00, 'Frutas', 'Genérico', 'KG', 20],
        ['Manzana Roja', 'Manzana roja, por kilo', 48.00, 'Frutas', 'Genérico', 'KG', 15],

        // Congelados
        ['Hielo 5 kg', 'Bolsa de hielo en cubos, 5 kg', 32.00, 'Hielo', 'Genérico', 'UN', 20],
        ['Cornetto Holanda Chocolate', 'Cono de helado sabor chocolate', 28.00, 'Helados', 'Holanda', 'UN', 20],

        // Limpieza
        ['Detergente Ariel 1 kg', 'Detergente en polvo', 62.00, 'Detergente', 'Ariel', 'UN', 12],
        ['Detergente Roma 1 kg', 'Detergente en polvo multiusos', 38.00, 'Detergente', 'Roma', 'UN', 15],
        ['Suavitel Primavera 850 ml', 'Suavizante de telas', 31.00, 'Suavizantes', 'Suavitel', 'UN', 12],
        ['Downy Libre Enjuague 800 ml', 'Suavizante de telas', 42.00, 'Suavizantes', 'Downy', 'UN', 10],
        ['Cloralex 950 ml', 'Blanqueador desinfectante', 23.00, 'Cloro', 'Cloralex', 'UN', 20],
        ['Pinol Original 828 ml', 'Limpiador de pino', 32.00, 'Limpiadores', 'Pinol', 'UN', 15],
        ['Fabuloso Lavanda 1 L', 'Limpiador multiusos', 32.00, 'Limpiadores', 'Fabuloso', 'UN', 15],

        // Higiene personal
        ['Papel Higiénico Pétalo 4 rollos', 'Papel higiénico doble hoja', 34.00, 'Papel Higiénico', 'Pétalo', 'UN', 24],
        ['Pasta Dental Colgate 100 ml', 'Pasta dental triple acción', 32.00, 'Pasta Dental', 'Colgate', 'UN', 15],
        ['Cepillo Dental Oral-B', 'Cepillo dental cerdas medias', 28.00, 'Cepillos Dentales', 'Oral-B', 'UN', 12],
        ['Jabón Dove Original 90 g', 'Jabón de tocador', 29.00, 'Jabón de Baño', 'Dove', 'UN', 18],
        ['Shampoo Head & Shoulders 375 ml', 'Shampoo anticaspa', 98.00, 'Shampoo', 'Head & Shoulders', 'UN', 8],
        ['Shampoo Pantene 400 ml', 'Shampoo restauración', 92.00, 'Shampoo', 'Pantene', 'UN', 8],
        ['Desodorante Rexona Aerosol 150 ml', 'Antitranspirante en aerosol', 82.00, 'Desodorantes', 'Rexona', 'UN', 8],
        ['Rastrillo Gillette Prestobarba 2 pz', 'Rastrillo desechable 3 hojas', 68.00, 'Rastrillos', 'Gillette', 'UN', 10],
        ['Pañales Huggies Etapa 3 40 pz', 'Pañales para bebé etapa 3', 310.00, 'Pañales', 'Huggies', 'UN', 6],

        // Farmacia
        ['Tempra 500 mg 24 tabletas', 'Paracetamol', 88.00, 'Medicamentos OTC', 'Tempra', 'UN', 8],
        ['Aspirina 500 mg 20 tabletas', 'Ácido acetilsalicílico', 62.00, 'Medicamentos OTC', 'Aspirina', 'UN', 8],
        ['Curitas 20 pz', 'Vendas adhesivas surtidas', 32.00, 'Curitas', 'Curitas', 'UN', 10],
    ];

    public function run(): void
    {
        $categories = DB::table('categories as c')
            ->join('departments as d', 'd.id', '=', 'c.departament_id')
            ->get(['c.id', 'c.name', 'd.code as dep_code'])
            ->keyBy('name');
        $brands = DB::table('brands')->pluck('id', 'name');
        $providers = DB::table('providers')->pluck('id', 'name');
        $units = DB::table('product_unit')->pluck('id', 'code');
        $warehouses = DB::table('warehouses')->orderBy('id')->pluck('id')->all();

        $skuCounters = [];

        foreach (self::PRODUCTS as $i => [$name, $desc, $price, $categoryName, $brandName, $unitCode, $stock]) {
            $category = $categories[$categoryName] ?? throw new \RuntimeException("Categoría no encontrada: {$categoryName}");

            $providerName = $brandName === 'Genérico'
                ? (self::GENERIC_PROVIDER[$categoryName] ?? self::DEFAULT_PROVIDER)
                : (self::BRAND_PROVIDER[$brandName] ?? self::DEFAULT_PROVIDER);

            $skuCounters[$category->dep_code] = ($skuCounters[$category->dep_code] ?? 0) + 1;
            $sku = $category->dep_code . '-' . str_pad($skuCounters[$category->dep_code], 4, '0', STR_PAD_LEFT);

            $productId = DB::table('products')->insertGetId([
                'status' => 'AC',
                'sku' => $sku,
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'upc' => $this->fakeEan13($i + 1),
                'provider_id' => $providers[$providerName] ?? throw new \RuntimeException("Proveedor no encontrado: {$providerName}"),
                'image_url' => null,
                'category_id' => $category->id,
                'brand_id' => $brands[$brandName] ?? throw new \RuntimeException("Marca no encontrada: {$brandName}"),
                'unit_id' => $units[$unitCode],
            ]);

            // Almacén principal con el stock indicado, sucursal con ~la mitad
            foreach ($warehouses as $w => $warehouseId) {
                DB::table('warehouse_stock')->insert([
                    'product_id' => $productId,
                    'warehouse_id' => $warehouseId,
                    'current_stock' => $w === 0 ? $stock : round($stock / 2, $unitCode === 'KG' ? 2 : 0),
                    'unit_type' => $unitCode,
                    'last_updated' => now(),
                ]);
            }
        }
    }

    /**
     * EAN-13 ficticio: 750 (México) + 9 dígitos + dígito verificador.
     */
    private function fakeEan13(int $seq): string
    {
        $base = '750' . '9' . str_pad((string) $seq, 8, '0', STR_PAD_LEFT);

        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += (int) $base[$i] * ($i % 2 === 0 ? 1 : 3);
        }

        return $base . ((10 - ($sum % 10)) % 10);
    }
}
