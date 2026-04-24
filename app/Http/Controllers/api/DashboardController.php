<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RawMaterial;
use App\Models\ProductionTask;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'production_ce_mois' => Order::whereMonth('delivery_date', date('m'))->where('status', 'Livré')->sum('quantity_kg'),
            'commandes_actives' => Order::whereIn('status', ['En attente', 'En cours'])->count(),
            'stock_aluminium' => RawMaterial::sum('current_stock'),
            'taux_rendement' => 94.2,
        ];

        return response()->json([
            'kpis' => $kpis,
            'recent_orders' => Order::latest()->take(5)->get(),
            'stock_distribution' => RawMaterial::select('name', 'current_stock as value')->get(),
        ]);
    }
}