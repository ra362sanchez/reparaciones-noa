<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Client;
use App\Models\Brand;
use App\Models\DeviceType;
use App\Models\DeviceModel;
use App\Models\Equipment;
use App\Models\WorkOrder;
use App\Models\Employee;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::all();
        $brands = Brand::where('active', true)->get();
        $deviceTypes = DeviceType::where('active', true)->get();
        $deviceModels = DeviceModel::where('active', true)->get();
        $equipment = Equipment::all();
        $branches = \App\Models\Branch::all();
        $employees = Employee::orderBy('name')->get();
        // Get paginated or recent orders
        $orders = WorkOrder::with(['client', 'equipment.brand', 'equipment.deviceModel', 'branch'])->latest()->take(100)->get();

        $quoteData = null;
        if ($request->has('quote_id')) {
            $quote = \App\Models\Quote::with(['client', 'equipment.brand', 'equipment.deviceModel'])->find($request->quote_id);
            if ($quote) {
                $quoteData = $quote;
            }
        }

        return view('service_center.work_orders.index', compact('clients', 'brands', 'deviceTypes', 'deviceModels', 'equipment', 'orders', 'branches', 'employees', 'quoteData'));
    }

    public function apiIndex()
    {
        $orders = WorkOrder::with(['client', 'equipment.brand', 'equipment.deviceModel', 'branch'])->latest()->take(100)->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'equipment_id' => 'required',
            'branch_id' => 'nullable',
            'priority' => 'required',
            'status' => 'required',
            'area' => 'nullable',
            'job' => 'required',
            'general_description' => 'nullable',
            'diagnostic' => 'nullable',
            'warranty' => 'nullable',
            'password' => 'nullable',
            'accessories' => 'nullable',
            'promised_date' => 'nullable',
            'budget' => 'nullable',
            'advance' => 'nullable',
            'task_template' => 'nullable',
            'responsible' => 'nullable',
        ]);

        $order = WorkOrder::create($validated);

        return response()->json([
            'success' => true,
            'order' => $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'branch'])
        ]);
    }

    public function update(Request $request, WorkOrder $order)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'equipment_id' => 'required',
            'branch_id' => 'nullable',
            'priority' => 'required',
            'status' => 'required',
            'area' => 'nullable',
            'job' => 'required',
            'general_description' => 'nullable',
            'diagnostic' => 'nullable',
            'warranty' => 'nullable',
            'password' => 'nullable',
            'accessories' => 'nullable',
            'promised_date' => 'nullable',
            'budget' => 'nullable',
            'advance' => 'nullable',
            'task_template' => 'nullable',
            'responsible' => 'nullable',
        ]);

        $order->update($validated);

        return response()->json([
            'success' => true,
            'order' => $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'branch'])
        ]);
    }

    public function printA4(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        $branch = \App\Models\Branch::first(); 

        return view('service_center.work_orders.print-a4', compact('order', 'branch'));
    }

    public function printTicket(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        $branch = \App\Models\Branch::first(); 

        return view('service_center.work_orders.print-ticket', compact('order', 'branch'));
    }

    public function printQuickReport(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        $branch = \App\Models\Branch::first(); 

        return view('service_center.work_orders.quick-report', compact('order', 'branch'));
    }

    public function printSummary()
    {
        $orders = WorkOrder::with(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType'])
            ->whereIn('status', ['entrada', 'reparacion', 'Sin estado', 'Chequeo', 'Pendiente'])
            ->orderBy('area')
            ->get()
            ->groupBy('area');

        $branch = \App\Models\Branch::first();
        return view('service_center.work_orders.print-summary', compact('orders', 'branch'));
    }

    public function printLabel(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        
        return view('service_center.work_orders.print-label', compact('order'));
    }

    public function printWithdrawal(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        $branch = \App\Models\Branch::first();
        return view('service_center.work_orders.print-withdrawal', compact('order', 'branch'));
    }

    public function printInvoice(WorkOrder $order)
    {
        $order->load(['client', 'equipment.brand', 'equipment.deviceModel', 'equipment.deviceType']);
        $branch = \App\Models\Branch::first();
        return view('service_center.work_orders.print-invoice', compact('order', 'branch'));
    }

    public function destroy(WorkOrder $order)
    {
        $order->delete();
        return response()->json(['success' => true]);
    }

    public function deliver(WorkOrder $order)
    {
        $order->update([
            'status' => 'Entregado',
            'area' => 'Entregado'
        ]);

        return response()->json(['success' => true]);
    }

    public function history(Request $request)
    {
        $deliveredQuery = WorkOrder::where('status', 'Entregado')
            ->with(['client', 'equipment.brand', 'equipment.deviceModel', 'branch']);

        $deletedQuery = WorkOrder::onlyTrashed()
            ->with(['client', 'equipment.brand', 'equipment.deviceModel', 'branch']);

        if ($request->filled('from')) {
            $deliveredQuery->where('updated_at', '>=', $request->from);
            $deletedQuery->where('deleted_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $deliveredQuery->where('updated_at', '<=', $request->to . ' 23:59:59');
            $deletedQuery->where('deleted_at', '<=', $request->to . ' 23:59:59');
        }

        $deliveredOrders = $deliveredQuery->latest('updated_at')->get();
        $deletedOrders = $deletedQuery->latest('deleted_at')->get();

        return view('service_center.work_orders.history', compact('deliveredOrders', 'deletedOrders'));
    }
}
