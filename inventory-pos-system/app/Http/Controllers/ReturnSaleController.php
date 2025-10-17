<?php

namespace App\Http\Controllers;

use App\Models\ReturnModel;
use App\Models\Sale;
use App\Models\ReturnItem;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReturnSaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Returns/Index', [
            'returns' => ReturnModel::with(['sale', 'customer'])->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Returns/Create', [
            'sales' => Sale::with('saleItems.product')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'return_date' => 'required|date',
            'reason' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.sale_item_id' => 'required|exists:sale_items,id',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.return_quantity' => 'required|integer|min:1',
            'items.*.refund_amount' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $sale = Sale::findOrFail($request->sale_id);

            $return = ReturnModel::create([
                'sale_id' => $request->sale_id,
                'customer_id' => $sale->customer_id,
                'return_date' => $request->return_date,
                'total_refund' => $request->total_refund,
                'reason' => $request->reason,
                'processed_by' => Auth::id(),
                'status' => 'pending',
            ]);

            foreach ($request->items as $item) {
                ReturnItem::create([
                    'return_id' => $return->id,
                    'sale_item_id' => $item['sale_item_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['return_quantity'],
                    'refund_amount' => $item['refund_amount'],
                ]);
            }
        });

        return redirect()->route('returns.index')->with('success', 'Return request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ReturnModel $return)
    {
        $return->load(['sale.saleItems.product', 'customer', 'returnItems.product']);
        return Inertia::render('Returns/Show', [
            'returns' => $return,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReturnModel $return)
    {
        $return->load(['sale.saleItems.product', 'customer', 'returnItems.product']);
        return Inertia::render('Returns/Edit', [
            'returns' => $return,
            'sales' => Sale::with('saleItems.product')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReturnModel $return)
    {
        if ($request->has('status')) {
            $return->update(['status' => $request->status]);

            if ($request->status === 'approved') {
                DB::transaction(function () use ($return) {
                    foreach ($return->returnItems as $item) {
                        $product = Product::find($item->product_id);
                        $product->quantity += $item->quantity;
                        $product->save();
                    }

                    Transaction::create([
                        'type' => 'expense',
                        'reference_type' => 'return',
                        'reference_id' => $return->id,
                        'amount' => $return->total_refund,
                        'transaction_date' => now(),
                    ]);
                });
            }

            return redirect()->route('returns.index')->with('success', 'Return status updated successfully.');
        }

        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'return_date' => 'required|date',
            'reason' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.sale_item_id' => 'required|exists:sale_items,id',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.return_quantity' => 'required|integer|min:1',
            'items.*.refund_amount' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $return) {
            $sale = Sale::findOrFail($request->sale_id);

            $return->update([
                'sale_id' => $request->sale_id,
                'customer_id' => $sale->customer_id,
                'return_date' => $request->return_date,
                'total_refund' => $request->total_refund,
                'reason' => $request->reason,
            ]);

            $return->returnItems()->delete();

            foreach ($request->items as $item) {
                ReturnItem::create([
                    'return_id' => $return->id,
                    'sale_item_id' => $item['sale_item_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['return_quantity'],
                    'refund_amount' => $item['refund_amount'],
                ]);
            }
        });

        return redirect()->route('returns.index')->with('success', 'Return request updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReturnModel $return)
    {
        $return->delete();

        return redirect()->route('returns.index')->with('success', 'Return request deleted successfully.');
    }
}
