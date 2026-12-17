<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Proveedores típicos de una tienda de abarrotes en Guadalajara.
 *
 * IMPORTANTE: los datos fiscales y bancarios (RFC, CLABE, teléfonos, correos)
 * son FICTICIOS y solo sirven para desarrollo. Los correos usan example.com.
 */
class Providers extends Seeder
{
    /** Clave de banco (3 primeros dígitos de la CLABE) */
    private const BANKS = [
        'BBVA México' => '012',
        'Banamex' => '002',
        'Santander' => '014',
        'Banorte' => '072',
        'HSBC' => '021',
        'Scotiabank' => '044',
    ];

    /**
     * [nombre, razón social, RFC, régimen SAT, dirección, días crédito, límite crédito,
     *  banco, teléfono, correo, notas, última visita (días atrás)]
     *
     * Régimen SAT: 601 = General de Ley PM, 612 = PF con actividad empresarial, 626 = RESICO
     */
    public const PROVIDERS = [
        ['Grupo Bimbo', 'Grupo Bimbo, S.A.B. de C.V.', 'GBI810310AB1', '601', 'Zona Industrial, Guadalajara, Jal.', 7, 15000, 'BBVA México', '33 3800 1001', 'pedidos.bimbo@example.com', 'Ruta lunes, miércoles y viernes. Bimbo, Marinela, Barcel y Ricolino. Cambia producto caducado en ruta.', 2],
        ['Sabritas (PepsiCo)', 'Sabritas, S. de R.L. de C.V.', 'SAB660512KT4', '601', 'El Salto, Jal.', 7, 12000, 'Banamex', '33 3800 1002', 'pedidos.sabritas@example.com', 'Ruta martes y viernes. Sabritas, Ruffles, Gamesa y Quaker.', 3],
        ['Coca-Cola FEMSA', 'Coca-Cola FEMSA, S.A.B. de C.V.', 'CCF930831MN2', '601', 'Zapopan, Jal.', 0, 0, 'BBVA México', '33 3800 1003', 'pedidos.cocacola@example.com', 'Ruta diaria. Pago de contado al entregar. Recoge envase retornable.', 1],
        ['GEPP', 'Grupo Embotellador GEPP, S.A.P.I. de C.V.', 'GEP110405HJ7', '601', 'Tlaquepaque, Jal.', 0, 0, 'Santander', '33 3800 1004', 'pedidos.gepp@example.com', 'Pepsi y Gatorade. Ruta martes y sábado.', 4],
        ['Grupo Lala', 'Comercializadora de Lácteos y Derivados, S.A. de C.V.', 'CLD850220QW3', '601', 'Zona Industrial, Guadalajara, Jal.', 7, 10000, 'Banorte', '33 3800 1005', 'pedidos.lala@example.com', 'Ruta diaria temprano. Requiere refrigerador limpio.', 1],
        ['Alpura', 'Ganaderos Productores de Leche Pura, S.A.P.I. de C.V.', 'GPL700818RT5', '601', 'Tlajomulco, Jal.', 7, 6000, 'BBVA México', '33 3800 1006', 'pedidos.alpura@example.com', 'Ruta lunes, miércoles y viernes.', 3],
        ['Danone de México', 'Danone de México, S.A. de C.V.', 'DME730301PL8', '601', 'Zapopan, Jal.', 7, 6000, 'HSBC', '33 3800 1007', 'pedidos.danone@example.com', 'Danone y Bonafont.', 5],
        ['Grupo Modelo', 'Cervecería Modelo de México, S. de R.L. de C.V.', 'CMM921109AZ6', '601', 'Zapopan, Jal.', 0, 0, 'Banamex', '33 3800 1008', 'pedidos.modelo@example.com', 'Corona y Victoria. Venta solo con licencia de alcoholes vigente.', 6],
        ['Heineken México', 'Cervecería Cuauhtémoc Moctezuma, S.A. de C.V.', 'CCM890719BX9', '601', 'Guadalajara, Jal.', 0, 0, 'Banorte', '33 3800 1009', 'pedidos.heineken@example.com', 'Tecate e Indio.', 6],
        ['Nestlé México', 'Nestlé México, S.A. de C.V.', 'NME610911KK1', '601', 'Zapopan, Jal.', 15, 8000, 'Santander', '33 3800 1010', 'pedidos.nestle@example.com', 'Nescafé, Maggi, Carlos V, Abuelita. Pedido por preventa.', 10],
        ['Sigma Alimentos', 'Sigma Alimentos Comercial, S.A. de C.V.', 'SAC800505MT2', '601', 'Tlaquepaque, Jal.', 7, 8000, 'Banorte', '33 3800 1011', 'pedidos.sigma@example.com', 'FUD y San Rafael. Carnes frías refrigeradas.', 3],
        ['Grupo Herdez', 'Herdez, S.A. de C.V.', 'HER411022LP4', '601', 'Zapopan, Jal.', 15, 6000, 'BBVA México', '33 3800 1012', 'pedidos.herdez@example.com', 'Herdez, McCormick, Doña María, Del Monte.', 12],
        ['La Costeña', 'Conservas La Costeña, S.A. de C.V.', 'CCO230512DS7', '601', 'Guadalajara, Jal.', 15, 5000, 'Banamex', '33 3800 1013', 'pedidos.costena@example.com', 'Chiles y frijoles en lata.', 14],
        ['Unilever de México', 'Unilever de México, S. de R.L. de C.V.', 'UME781129HG3', '601', 'Zapopan, Jal.', 15, 8000, 'HSBC', '33 3800 1014', 'pedidos.unilever@example.com', 'Knorr, Dove, Rexona, Holanda.', 9],
        ['Procter & Gamble', 'Procter & Gamble de México, S. de R.L. de C.V.', 'PGM480601RE5', '601', 'Guadalajara, Jal.', 15, 10000, 'Santander', '33 3800 1015', 'pedidos.pg@example.com', 'Ariel, Ace, Downy, Pantene, H&S, Oral-B, Gillette, Pampers.', 11],
        ['Colgate-Palmolive', 'Colgate-Palmolive, S.A. de C.V.', 'CPA250906NB8', '601', 'Guadalajara, Jal.', 15, 6000, 'BBVA México', '33 3800 1016', 'pedidos.colgate@example.com', 'Colgate, Fabuloso, Suavitel.', 11],
        ['Kimberly-Clark de México', 'Kimberly-Clark de México, S.A.B. de C.V.', 'KCM611114CV2', '601', 'Guadalajara, Jal.', 15, 8000, 'Banorte', '33 3800 1017', 'pedidos.kimberly@example.com', 'Pétalo, Kleenex, Huggies.', 13],
        ['Alen del Norte', 'Alen del Norte, S.A. de C.V.', 'ANO720415TY6', '601', 'Tlaquepaque, Jal.', 15, 4000, 'Banorte', '33 3800 1018', 'pedidos.alen@example.com', 'Pinol y Cloralex.', 15],
        ['Kellanova', 'Kellogg Company México, S. de R.L. de C.V.', 'KCM510101QA4', '601', 'Zapopan, Jal.', 15, 5000, 'Scotiabank', '33 3800 1019', 'pedidos.kellanova@example.com', 'Cereales Kellogg\'s.', 16],
        ['Comercializadora de Carnes de Occidente', 'Comercializadora de Carnes de Occidente, S.A. de C.V.', 'CCO050318GH1', '601', 'Mercado de Abastos, Guadalajara, Jal.', 0, 0, 'Santander', '33 3800 1020', 'pedidos.carnes@example.com', 'Distribuye Sukarne (res) y Pilgrim\'s (pollo). Entrega martes y viernes.', 3],
        ['Nadro', 'Nacional de Drogas, S.A. de C.V.', 'NDR430101JK5', '601', 'Zapopan, Jal.', 30, 5000, 'BBVA México', '33 3800 1021', 'pedidos.farmacia@example.com', 'Medicamentos de libre venta y primeros auxilios.', 20],
        ['Abarrotera Mayorista de Occidente', 'Abarrotera Mayorista de Occidente, S.A. de C.V.', 'AMO990712PQ3', '626', 'Mercado de Abastos, Guadalajara, Jal.', 0, 0, 'Banamex', '33 3800 1022', 'ventas@abarrotera.example.com', 'Mayorista: abarrotes secos, aceites, arroz, frijol, sopas, café, latería, Roma, Electrolit, cerveza no cubierta por ruta.', 4],
        ['Frutas y Legumbres El Abasto', 'María Guadalupe Ramírez Torres', 'RATM780925AB4', '612', 'Mercado de Abastos, Bodega 214, Guadalajara, Jal.', 0, 0, 'Banorte', '33 3800 1023', 'elabasto@example.com', 'Compra diaria de fruta y verdura a granel. Pago en efectivo.', 0],
        ['Cremería Los Altos', 'José Luis Hernández Gómez', 'HEGJ700312CD5', '612', 'Tepatitlán de Morelos, Jal.', 7, 3000, 'BBVA México', '378 700 1024', 'cremeria.losaltos@example.com', 'Quesos frescos de Los Altos de Jalisco: panela, Oaxaca, fresco.', 3],
        ['Tortillería La Guadalupana', 'Ana Patricia López Sánchez', 'LOSA850704EF6', '626', 'Colonia Del Fresno, Guadalajara, Jal.', 0, 0, 'Banorte', '33 3800 1025', 'tortilleria.guadalupana@example.com', 'Tortilla de maíz por kilo, entrega diaria a las 7:00.', 0],
        ['Fábrica de Hielo Cristal', 'Hielo Cristal de Jalisco, S.A. de C.V.', 'HCJ120601GH7', '626', 'Tlaquepaque, Jal.', 0, 0, 'Santander', '33 3800 1026', 'hielo.cristal@example.com', 'Bolsas de hielo de 5 kg. Pedido por WhatsApp.', 2],
    ];

    public function run(): void
    {
        $rows = [];

        foreach (self::PROVIDERS as $i => $p) {
            $rows[] = [
                'name' => $p[0],
                'business_name' => $p[1],
                'tax_id' => $p[2],
                'tax_regime' => $p[3],
                'address' => $p[4],
                'credit_days' => $p[5],
                'credit_limit' => $p[6],
                'bank_name' => $p[7],
                'clabe' => $this->fakeClabe(self::BANKS[$p[7]], $i + 1),
                'phone' => $p[8],
                'email' => $p[9],
                'notes' => $p[10],
                'last_visit' => now()->subDays($p[11])->setTime(9, 30),
                'logo_url' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('providers')->insert($rows);
    }

    /**
     * Genera una CLABE ficticia de 18 dígitos con dígito verificador válido.
     */
    private function fakeClabe(string $bank, int $seed): string
    {
        $base = $bank . '320' . str_pad((string) (10000000000 + $seed * 7919), 11, '0', STR_PAD_LEFT);
        $base = substr($base, 0, 17);

        $weights = [3, 7, 1];
        $sum = 0;
        for ($i = 0; $i < 17; $i++) {
            $sum += ((int) $base[$i] * $weights[$i % 3]) % 10;
        }

        return $base . ((10 - ($sum % 10)) % 10);
    }
}
