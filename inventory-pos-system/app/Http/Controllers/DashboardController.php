<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\ReturnModel;
use App\Models\Sale;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Sale::sum('grand_total');
        $totalPurchases = Purchase::sum('total_amount');
        $totalReturns = ReturnModel::where('status', 'approved')->sum('total_refund');
        $totalEmployees = Employee::count();
        $stockValue = Product::all()->sum(function ($product) {
            return $product->quantity * $product->purchase_price;
        });

        return Inertia::render('Dashboard', [
            'totalSales' => $totalSales,
            'totalPurchases' => $totalPurchases,
            'totalReturns' => $totalReturns,
            'totalEmployees' => $totalEmployees,
            'stockValue' => $stockValue,
        ]);
    }
}
