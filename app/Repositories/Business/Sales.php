<?php

namespace App\Repositories\Business;

use App\Http\Dtos\Business\IncomeDistributionDTO;
use App\Http\Dtos\Business\IncomeSummaryDTO;
use App\Http\Dtos\Business\MostSelledProductDTO;
use App\Http\Dtos\Business\RecentSaleDTO;
use Illuminate\Support\Facades\DB;

class Sales
{
    public static function getRecentSales($dashboard = false)
    {
        // get today date
        $today = date('Y-m-d');
        $max_results = 15; // set the maximum number of recent sales to retrieve

        try {
            $ventas = DB::table('sales as s')
            ->leftJoin('sales_details as sd', 's.id', '=', 'sd.sale_id')
            ->leftJoin('payment_method as pm', 'sd.payment_method_id', '=', 'pm.id')
            ->select(
                DB::raw("'VT-' || s.id as folio"),
                's.date as fecha',
                DB::raw('SUM(sd.quantity) as articulos'),
                'pm.name as pago',
                's.total_amount as total'
            )
            ->groupBy('s.id', 's.date', 'pm.name', 's.total_amount')
            ->orderBy('s.date', 'desc')
            ->when($dashboard, function ($query) use ($today, $max_results) {
                $query->whereDate('s.date', '>=', $today);
                $query->limit($max_results);
            })
            ->get();

            return RecentSaleDTO::collect($ventas);
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener las ventas recientes: '.$e->getMessage());
        }
    }

    /**
     * Get the detail of a single sale: header data plus its products
     *
     * @param int $id The sale id
     * @return array|null Null when the sale does not exist
     * @throws \Exception
     */
    public static function getSaleDetail(int $id)
    {
        try {
            $sale = DB::table('sales as s')
                ->leftJoin('clients as c', 's.client_id', '=', 'c.id')
                ->where('s.id', $id)
                ->select('s.id', 's.date', 's.total_amount', 'c.name as client')
                ->first();

            if (!$sale) {
                return null;
            }

            $items = DB::table('sales_details as sd')
                ->leftJoin('products as p', 'sd.product_id', '=', 'p.id')
                ->leftJoin('payment_method as pm', 'sd.payment_method_id', '=', 'pm.id')
                ->leftJoin('warehouses as w', 'sd.warehouse_id', '=', 'w.id')
                ->where('sd.sale_id', $id)
                ->orderBy('sd.id')
                ->select(
                    'sd.product_id',
                    'p.name',
                    'p.sku',
                    'sd.quantity',
                    'sd.unit_type',
                    'sd.price_per_unit',
                    'sd.total_price',
                    'pm.name as payment',
                    'w.name as warehouse'
                )
                ->get();

            $first = $items->first();

            return [
                'id'        => (int)$sale->id,
                'folio'     => 'VT-'.$sale->id,
                'fecha'     => $sale->date,
                'cliente'   => $sale->client,
                'pago'      => $first ? $first->payment : null,
                'almacen'   => $first ? $first->warehouse : null,
                'total'     => (float)$sale->total_amount,
                'articulos' => (float)$items->sum('quantity'),
                'productos' => $items->map(fn ($i) => [
                    'id'       => $i->product_id !== null ? (int)$i->product_id : null,
                    'nombre'   => $i->name ?? 'Producto eliminado',
                    'sku'      => $i->sku,
                    'cantidad' => (float)$i->quantity,
                    'unidad'   => $i->unit_type,
                    'precio'   => (float)$i->price_per_unit,
                    'subtotal' => (float)$i->total_price,
                ])->values(),
            ];
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener el detalle de la venta: '.$e->getMessage());
        }
    }

    /**
     * Get the most selled products
     *
     * @return MostSelledProductDTO[]
     * @param int $limit The maximum number of most selled products to retrieve
     * @throws \Exception
     */
    public static function getMostSelledProducts(int $limit = 20)
    {
        try {
            $mostSelledProducts = DB::table('sales_details as sd')
            ->join('products as p', 'sd.product_id', '=', 'p.id')
            ->join('categories as c', 'p.category_id', '=', 'c.id')
            ->select(
                'p.id as id',
                'p.name as name',
                'c.name as category',
                DB::raw('SUM(sd.quantity) as unitsSold'),
                DB::raw('SUM(sd.quantity * sd.price_per_unit) as revenue')
            )
            ->groupBy('p.id', 'p.name', 'c.name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get();

            return MostSelledProductDTO::collect($mostSelledProducts);
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener los productos más vendidos: '.$e->getMessage());
        }
    }

    /**
     * Get today's revenue
     *
     * @return float
     * @throws \Exception
     */
    public static function getTodayRevenue()
    {
        try {
            $totalHoy = DB::table('sales as s')
            ->whereRaw("(s.date at time zone 'America/Mexico_City')::date = (now() at time zone 'America/Mexico_City')::date")
            ->sum('s.total_amount');
            return (float)$totalHoy;
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener los ingresos de hoy: '.$e->getMessage());
        }
    }

    /**
     * Get the summary of today's sales, including the total quantity of items sold.
     *
     * @return int
     * @throws \Exception
     */
    public static function getTodaySalesSummary()
    {
        try {
            $summary = DB::table('sales as s')
                ->join('sales_details as sd', 's.id', '=', 'sd.sale_id')
                ->whereRaw("(s.date at time zone 'America/Mexico_City')::date = (now() at time zone 'America/Mexico_City')::date")
                ->sum('sd.quantity');
            return (int)$summary;
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener el resumen de ventas: '.$e->getMessage());
        }
    }

    /**
     * Get today's income distribution grouped by payment method
     *
     * @param string $period The period for which to get the income distribution ('today', 'week', 'month')
     * @return IncomeDistributionDTO[]
     * @throws \Exception
     */
    public static function getIncomeDistribution(string $period)
    {
        try {

            // time zone
            $tz = 'America/Mexico_City';

            $nowLocal = "(now() AT TIME ZONE '$tz')";

            $saleLocal = "(s.date AT TIME ZONE '$tz')";

            $distribution = DB::table('sales as s')
                ->join('sales_details as sd', 's.id', '=', 'sd.sale_id')
                ->join('payment_method as pm', 'sd.payment_method_id', '=', 'pm.id')
                ->select(
                    DB::raw("
                        CASE pm.name
                            WHEN 'Bank Transfer' THEN 'Transferencia'
                            WHEN 'Credit Card'   THEN 'Tarjeta'
                            WHEN 'Cash'          THEN 'Efectivo'
                            ELSE 'Otros'
                        END as method
                    "),
                    DB::raw('SUM(sd.quantity) as quantity'),
                    DB::raw('SUM(sd.quantity * sd.price_per_unit) as total')
                )
                ->when(in_array($period, ['today', 'week', 'month']), function ($query) use ($period, $nowLocal, $saleLocal) {
                    $unit = ['today' => 'day', 'week' => 'week', 'month' => 'month'][$period];
                    return $query->whereRaw("$saleLocal >= date_trunc('$unit', $nowLocal)")
                                ->whereRaw("$saleLocal <  date_trunc('$unit', $nowLocal) + interval '1 $unit'");
                })
                ->groupBy('method')
                ->get();

            return IncomeDistributionDTO::collect($distribution);
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener la distribución de ingresos: '.$e->getMessage());
        }
    }

    /**
     * Obtiene el resumen de ingresos/transacciones agrupado según el período:
     * - today: por hora, de 08:00 a 23:00
     * - week:  por día de la semana (lunes a domingo)
     * - month: por semana del mes (Semana 1 = días 1-7, Semana 2 = 8-14, ...)
     *
     * Siempre regresa todos los buckets del período (en 0 si no hubo ventas).
     *
     * @param string $period El período de tiempo ('today', 'week', 'month').
     * @return array{period: string, rows: \Illuminate\Support\Collection, totals: array}
     * @throws \Exception Si ocurre un error al obtener el resumen de ingresos.
     */
    public static function getIncomeSummary(string $period = 'today')
    {
        try {

            if (!in_array($period, ['today', 'week', 'month'], true)) {
                $period = 'today';
            }

            $unit      = ['today' => 'day', 'week' => 'week', 'month' => 'month'][$period];
            $tz        = 'America/Mexico_City';
            $nowLocal  = "(now() AT TIME ZONE '$tz')";
            $saleLocal = "(s.date AT TIME ZONE '$tz')";

            $bucketExpr = match ($period) {
                'today' => "EXTRACT(HOUR FROM $saleLocal)::int",
                'week'  => "EXTRACT(ISODOW FROM $saleLocal)::int",
                'month' => "((EXTRACT(DAY FROM $saleLocal)::int - 1) / 7) + 1",
            };

            $grouped = DB::table('sales as s')
                ->select(
                    DB::raw("$bucketExpr as bucket"),
                    DB::raw('COUNT(s.id) as transactions'),
                    DB::raw('COALESCE(SUM(s.total_amount), 0) as total')
                )
                ->whereRaw("$saleLocal >= date_trunc('$unit', $nowLocal)")
                ->whereRaw("$saleLocal <  date_trunc('$unit', $nowLocal) + interval '1 $unit'")
                ->when($period === 'today', fn ($q) => $q->whereRaw("EXTRACT(HOUR FROM $saleLocal) BETWEEN 8 AND 23"))
                ->groupBy('bucket')
                ->get()
                ->keyBy('bucket');

            $rows = collect();
            $index = 0;

            foreach (self::incomeSummaryBuckets($period, $tz) as $key => $label) {
                $row          = $grouped->get($key);
                $transactions = $row ? (int)$row->transactions : 0;
                $total        = $row ? (float)$row->total : 0.0;

                $rows->push(new IncomeSummaryDTO(
                    index: $index++,
                    key: $key,
                    label: $label,
                    transactions: $transactions,
                    total: round($total, 2),
                    average: $transactions > 0 ? round($total / $transactions, 2) : 0.0,
                ));
            }

            $totalTransactions = $rows->sum('transactions');
            $totalIncome       = (float)$rows->sum('total');

            return [
                'period' => $period,
                'rows'   => $rows,
                'totals' => [
                    'transactions' => $totalTransactions,
                    'total'        => round($totalIncome, 2),
                    'average'      => $totalTransactions > 0 ? round($totalIncome / $totalTransactions, 2) : 0.0,
                ],
            ];
        } catch (\Exception $e) {
            throw new \Exception('Error al obtener el resumen de ingresos: '.$e->getMessage());
        }
    }

    /**
     * Genera los buckets (key => label) del período para rellenar los vacíos.
     */
    private static function incomeSummaryBuckets(string $period, string $tz): array
    {
        $buckets = [];

        switch ($period) {
            case 'today':
                for ($h = 0; $h <= 24; $h++) {
                    $buckets[$h] = sprintf('%02d:00', $h);
                }
                break;

            case 'week':
                $buckets = [
                    1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves',
                    5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo',
                ];
                break;

            case 'month':
                $daysInMonth = (int)(new \DateTime('now', new \DateTimeZone($tz)))->format('t');
                $weeks = (int)ceil($daysInMonth / 7);
                for ($w = 1; $w <= $weeks; $w++) {
                    $buckets[$w] = "Semana $w";
                }
                break;
        }

        return $buckets;
    }

}
