<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Product;
use App\Models\SaleItem;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Sales/Index', [
            'sales' => Sale::with('customer')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Sales/Create', [
            'customers' => Customer::all(),
            'products' => Product::where('quantity', '>', 0)->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required|string',
            'payment_status' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $sale = Sale::create([
                'invoice_no' => 'INV-' . time(),
                'customer_id' => $request->customer_id,
                'employee_id' => Auth::id(),
                'sale_date' => $request->sale_date,
                'total_amount' => $request->total_amount,
                'discount' => $request->discount,
                'tax' => $request->tax,
                'grand_total' => $request->grand_total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
            ]);

            foreach ($request->items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = Product::find($item['product_id']);
                $product->quantity -= $item['quantity'];
                $product->save();
            }

            Transaction::create([
                'type' => 'income',
                'reference_type' => 'sale',
                'reference_id' => $sale->id,
                'amount' => $sale->grand_total,
                'transaction_date' => $sale->sale_date,
            ]);
        });

        return redirect()->route('sales.index')->with('success', 'Sale created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        $sale->load(['customer', 'saleItems.product']);
        return Inertia::render('Sales/Show', [
            'sale' => $sale,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $sale->load('saleItems');
        return Inertia::render('Sales/Edit', [
            'sale' => $sale,
            'customers' => Customer::all(),
            'products' => Product::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required|string',
            'payment_status' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $sale) {
            // Revert stock changes from original sale
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                $product->quantity += $item->quantity;
                $product->save();
            }

            $sale->update([
                'customer_id' => $request->customer_id,
                'sale_date' => $request->sale_date,
                'total_amount' => $request->total_amount,
                'discount' => $request->discount,
                'tax' => $request->tax,
                'grand_total' => $request->grand_total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
            ]);

            $sale->saleItems()->delete();

            foreach ($request->items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product = Product::find($item['product_id']);
                $product->quantity -= $item['quantity'];
                $product->save();
            }

            $transaction = Transaction::where('reference_type', 'sale')->where('reference_id', $sale->id)->first();
            if ($transaction) {
                $transaction->update([
                    'amount' => $sale->grand_total,
                    'transaction_date' => $sale->sale_date,
                ]);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Sale updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        DB::transaction(function () use ($sale) {
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                $product->quantity += $item->quantity;
                $product->save();
            }

            Transaction::where('reference_type', 'sale')->where('reference_id', $sale->id)->delete();

            $sale->delete();
        });

        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }
}
