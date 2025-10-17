<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\ReturnModel;
use App\Models\Sale;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function sales()
    {
        return Inertia::render('Reports/Sales', [
            'sales' => Sale::with(['customer', 'employee'])->get(),
        ]);
    }

    public function purchases()
    {
        return Inertia::render('Reports/Purchases', [
            'purchases' => Purchase::with(['supplier', 'employee'])->get(),
        ]);
    }

    public function returns()
    {
        return Inertia::render('Reports/Returns', [
            'returns' => ReturnModel::with(['sale', 'customer', 'employee'])->get(),
        ]);
    }

    public function incomeVsExpense()
    {
        $income = Transaction::where('type', 'income')->sum('amount');
        $expense = Transaction::where('type', 'expense')->sum('amount');

        return Inertia::render('Reports/IncomeVsExpense', [
            'income' => $income,
            'expense' => $expense,
        ]);
    }
}
