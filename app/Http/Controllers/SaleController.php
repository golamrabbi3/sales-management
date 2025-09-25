<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sale::with('user', 'items.product');

        // Filter by customer name
        if ($request->filled('customer_name')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%');
            });
        }

        // Filter by product name
        if ($request->filled('product_name')) {
            $query->whereHas('items.product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->product_name . '%');
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }

        $sales = $query->latest()->paginate(10)->withQueryString();

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('sales.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            data: $request->all(),
            rules: [
                'user_id' => 'required|exists:users,id',
                'sale_date' => 'required|date',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric|min:0',
                'items.*.discount' => 'nullable|numeric|min:0',
                'items.*.note' => 'nullable|string|max:1000',
                'note_content' => 'nullable|string|max:1000',
            ],
            attributes: [
                'user_id' => 'Customer',
                'sale_date' => 'Sale Date',
                'items' => 'Items',
                'items.*.product_id' => 'Product',
                'items.*.quantity' => 'Quantity',
                'items.*.price' => 'Price',
                'items.*.discount' => 'Discount',
                'items.*.note' => 'Item Note',
                'note_content' => 'Note',
            ]
        );

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $sale = Sale::create([
                'user_id' => $request->user_id,
                'sale_date' => $request->sale_date,
                'total_amount' => 0, // Will be updated below
            ]);

            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $product = Product::find($itemData['product_id']);
                $item = $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'discount' => $itemData['discount'] ?? 0,
                ]);

                if (!empty($itemData['note'])) {
                    $item->note()->create([
                        'content' => $itemData['note'],
                    ]);
                }

                $totalAmount += ($item->price * $item->quantity) - $item->discount;
                $product->decrement('stock', $item->quantity);
            }

            $sale->update(['total_amount' => $totalAmount]);

            if ($request->filled('note_content')) {
                $sale->note()->create([
                    'content' => $request->note_content,
                ]);
            }

            DB::commit();

            return response()->json(['message' => 'Sale created successfully!', 'sale' => $sale->load('items')], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            logs()->error('Failed to create sale: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create sale.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sale = Sale::withTrashed()->findOrFail($id);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        $products = Product::all();
        return view('sales.edit', compact('sale',  'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'sale_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'items.*.note' => 'nullable|string|max:1000',
            'note_content' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // Restore stock from old items
            foreach ($sale->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }

            $sale->update([
                'user_id' => $request->user_id,
                'sale_date' => $request->sale_date,
            ]);

            $sale->items()->delete();

            $totalAmount = 0;
            foreach ($request->items as $itemData) {
                $product = Product::find($itemData['product_id']);
                $item = $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $itemData['quantity'],
                    'price' => $itemData['price'],
                    'discount' => $itemData['discount'] ?? 0,
                ]);

                if (!empty($itemData['note'])) {
                    $item->note()->updateOrCreate(
                        ['noteable_id' => $item->id, 'noteable_type' => get_class($item)],
                        ['content' => $itemData['note']]
                    );
                }

                $totalAmount += ($item->price * $item->quantity) - $item->discount;
                $product->decrement('stock', $item->quantity);
            }

            $sale->update(['total_amount' => $totalAmount]);

            if ($request->filled('note_content')) {
                $sale->note()->updateOrCreate(
                    ['noteable_id' => $sale->id, 'noteable_type' => Sale::class],
                    ['content' => $request->note_content]
                );
            } elseif ($sale->note) {
                $sale->note->delete();
            }

            DB::commit();

            return response()->json(['message' => 'Sale updated successfully!', 'sale' => $sale->load('items')]);
        } catch (\Exception $e) {
            DB::rollBack();
            logs()->error('Failed to update sale: ' . $e->getMessage());
            dd($e);
            return response()->json(['message' => 'Failed to update sale.', 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            // Soft delete related items
            $sale->items()->delete();
            // Soft delete the sale
            $sale->delete();
            DB::commit();

            if (request()->ajax()) {
                return response()->json(['message' => 'Sale moved to trash successfully.']);
            }

            return redirect()->route('sales.index')->with('success', 'Sale moved to trash successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            logs()->error('Failed to move sale to trash: ' . $e->getMessage());

            if (request()->ajax()) {
                return response()->json(['message' => 'Failed to move sale to trash.'], 500);
            }

            return redirect()->route('sales.index')->with('error', 'Failed to move sale to trash.');
        }
    }

    /**
     * Display a listing of the trashed resource.
     */
    public function trash()
    {
        $sales = Sale::onlyTrashed()->with('user', 'items.product')->latest()->paginate(10);
        return view('sales.trash', compact('sales'));
    }

    /**
     * Restore the specified resource from trash.
     */
    public function restore($id)
    {
        DB::beginTransaction();
        try {
            $sale = Sale::onlyTrashed()->findOrFail($id);
            $sale->items()->restore();
            $sale->restore();
            DB::commit();
            return redirect()->route('sales.trash')->with('success', 'Sale restored successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            logs()->error('Failed to restore sale: ' . $e->getMessage());
            return redirect()->route('sales.trash')->with('error', 'Failed to restore sale.');
        }
    }

    /**
     * Permanently delete the specified resource from storage.
     */
    public function forceDelete($id)
    {
        DB::beginTransaction();
        try {
            $sale = Sale::onlyTrashed()->findOrFail($id);
            // Restore stock before permanently deleting
            foreach ($sale->items as $item) {
                $item->product->increment('stock', $item->quantity);
            }
            $sale->forceDelete(); // This will also trigger deleting event for related items if set up
            DB::commit();
            return redirect()->route('sales.trash')->with('success', 'Sale permanently deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            logs()->error('Failed to permanently delete sale: ' . $e->getMessage());
            return redirect()->route('sales.trash')->with('error', 'Failed to permanently delete sale.');
        }
    }
}
