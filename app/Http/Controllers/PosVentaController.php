<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosVentaController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->where('stock', '>', 0)->get();
        $userBranch = Auth::user()->branches()->first() ?? Branch::first();
        
        // Check if there is an active register globally (since branch_id doesn't exist in DB yet)
        $currentRegister = \App\Models\CashRegister::where('status', 'abierta')
            ->first();

        // Fetch Work Orders ready for delivery (Check both status and area for 'Salida')
        $workOrders = \App\Models\WorkOrder::with(['client', 'equipment.brand', 'equipment.deviceModel'])
            ->where(function($query) {
                $query->whereIn('status', ['salida', 'Salida', 'SALIDA'])
                      ->orWhere('area', 'Salida')
                      ->orWhere('area', 'salida');
            })
            ->latest()
            ->get();
            
        return view('pos.ventas', compact('products', 'userBranch', 'currentRegister', 'workOrders'));
    }

    public function getDeliveredOrders()
    {
        $deliveredOrders = \App\Models\WorkOrder::with(['client'])
            ->whereIn('status', ['entregado', 'Entregado', 'ENTREGADO'])
            ->latest()
            ->limit(50)
            ->get();
            
        return response()->json($deliveredOrders);
    }

    public function processSale(Request $request)
    {
        $cart = $request->input('cart');
        $userBranch = Auth::user()->branches()->first() ?? Branch::first();
        
        if (!$userBranch) {
            return response()->json(['success' => false, 'message' => 'No se encontró una sucursal activa.'], 400);
        }

        // 1. Crear la Venta (Header)
        $sale = \App\Models\Sale::create([
            'user_id' => Auth::id(),
            'branch_id' => $userBranch->id,
            'client_id' => $request->clientId,
            'work_order_id' => $request->attachedOrderId,
            'subtotal' => $request->total, // Podrías calcularlo real con items
            'discount' => $request->discount ?? 0,
            'total' => $request->total,
            'received' => $request->receivedAmount ?? $request->total,
            'change' => max(0, ($request->receivedAmount ?? $request->total) - $request->total),
            'payment_method' => 'Efectivo',
        ]);

        foreach ($cart as $item) {
            // 2. Registrar detalle
            \App\Models\SaleDetail::create([
                'sale_id' => $sale->id,
                'product_id' => is_numeric($item['id']) ? $item['id'] : null,
                'description' => $item['name'],
                'price' => $item['selling_price'],
                'quantity' => $item['quantity'],
                'total' => $item['selling_price'] * $item['quantity'],
            ]);

            // 3. Reducir Stock
            if (is_numeric($item['id'])) {
                $product = Product::find($item['id']);
                if ($product) {
                    $product->stock = $product->stock - $item['quantity'];
                    $product->save();

                    $branchPivot = $product->branches()->where('branch_id', $userBranch->id)->first();
                    if ($branchPivot) {
                        $product->branches()->updateExistingPivot($userBranch->id, [
                            'stock' => max(0, $branchPivot->pivot->stock - $item['quantity'])
                        ]);
                    }
                }
            }
        }

        // 4. Si hay una orden vinculada, marcarla como ENTREGADA
        if ($request->has('attachedOrderId') && $request->attachedOrderId) {
            $order = \App\Models\WorkOrder::find($request->attachedOrderId);
            if ($order) {
                $order->status = 'Entregado';
                $order->area = 'Entregado';
                $order->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Venta procesada, stock actualizado y comprobante generado.',
            'sale_id' => $sale->id
        ]);
    }

    public function getInvoices(Request $request)
    {
        $filter = $request->input('filter', 'day');
        $userBranch = Auth::user()->branches()->first() ?? Branch::first();

        $query = \App\Models\Sale::with(['client', 'details']);
        
        if ($userBranch) {
            $query->where('branch_id', $userBranch->id);
        }

        if ($filter === 'day') {
            $query->whereDate('created_at', \Carbon\Carbon::today());
        } elseif ($filter === 'week') {
            $query->whereBetween('created_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
        } elseif ($filter === 'month') {
            $query->whereMonth('created_at', \Carbon\Carbon::now()->month)
                  ->whereYear('created_at', \Carbon\Carbon::now()->year);
        }

        $sales = $query->orderBy('id', 'asc')->get();
        return response()->json($sales);
    }
}
