<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Dtos\Products\ProductToSell;

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

// repos
use App\Repositories\Business\Sales;

class SellOrder extends Controller
{
    public function sell(Request $request)
    {

        $usr_id = $request->user()->id;
        if (!$usr_id) {
            return response()->json([
                'message' => 'No se encontro el usuario.',
                'status'  => 'error'
            ], 400);
        }

        // get the products array from json body
        $products = $request->input('products');
        $warehouse_id = $request->input('warehouse_id');
        // el cliente manda la key (EF, CR, TB...): los ids autoincrementales no son confiables entre bases
        $payment_method = DB::table('payment_method')->where('key', $request->input('payment_method'))->value('id');
        $client_id = $request->input('client_id');

        if (!$products || !$warehouse_id || !$payment_method) {
            return response()->json(['message' => 'Faltan datos requeridos', 'status' => 'error'], 400);
        }

        if (!is_array($products)) {
            return response()->json(['message' => 'El campo products debe ser un array', 'status' => 'error'], 400);
        }

        if (!$client_id) {
            $client_id = null;
        }

        $products = array_map(fn($product) => new ProductToSell(...$product), $products);

        // form the jsonb string for the stored procedure
        $products_json = json_encode($products);

        // call the stored procedure to register the sale

        try {
            DB::statement('CALL registrar_venta(?::jsonb, ?, ?, ?, ?)', [
                $products_json,
                $warehouse_id,
                $payment_method,
                $client_id,
                $usr_id
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al registrar la venta: '.$e->getMessage(), 'status' => 'error'], 500);
        }


        return response()->json(['message' => 'Venta registrada exitosamente', 'status' => 'success'], 201);

    }


    public function getRecentSales(Request $request)
    {
        try {
            // get the dashboard parameter from query
            $dashboard = (bool)$request->query('dashboard');
            $recentSales = Sales::getRecentSales($dashboard);
            return response()->json(['data' => $recentSales, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener las ventas recientes: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getSaleDetail(int $id)
    {
        try {
            $sale = Sales::getSaleDetail($id);
            if (!$sale) {
                return response()->json(['message' => 'La venta no existe', 'status' => 'error'], 404);
            }
            return response()->json(['data' => $sale, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener el detalle de la venta: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getMostSelledProducts()
    {
        try {
            $mostSelledProducts = Sales::getMostSelledProducts();
            return response()->json(['data' => $mostSelledProducts, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener los productos más vendidos: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getTodayRevenue()
    {
        try {
            $todayRevenue = Sales::getTodayRevenue();
            return response()->json(['data' => $todayRevenue, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener los ingresos de hoy: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getTodaySalesSummary()
    {
        try {
            $todaySalesSummary = Sales::getTodaySalesSummary();
            return response()->json(['data' => $todaySalesSummary, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener el resumen de ventas de hoy: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getIncomeDistribution(Request $request)
    {

        $week   = (bool)$request->query('week');
        $month  = (bool)$request->query('month');

        $str = 'today';

        if ($week) {
            $str = 'week';
        } elseif ($month) {
            $str = 'month';
        }

        try {
            $incomeDistribution = Sales::getIncomeDistribution($str);
            return response()->json(['data' => $incomeDistribution, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener la distribución de ingresos: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function getIncomeSummary(Request $request)
    {
        $week   = (bool)$request->query('week');
        $month  = (bool)$request->query('month');

        $str = 'today';

        if ($week) {
            $str = 'week';
        } elseif ($month) {
            $str = 'month';
        }

        try {
            $incomeSummary = Sales::getIncomeSummary($str);
            return response()->json(['data' => $incomeSummary, 'status' => 'success'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al obtener el resumen de ingresos: '.$e->getMessage(), 'status' => 'error'], 500);
        }
    }

}
