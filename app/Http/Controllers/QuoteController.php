<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Quote;
use Barryvdh\DomPDF\Facade\Pdf;

class QuoteController extends Controller
{
    public function index()
    {
        $brands = \App\Models\Brand::where('active', true)->orderBy('name')->get();
        $deviceTypes = \App\Models\DeviceType::where('active', true)->orderBy('name')->get();
        $quotes = Quote::with(['client', 'equipment.brand', 'equipment.deviceModel'])
            ->orderBy('id', 'asc')
            ->get();
        $config = [
            'validity_days' => \App\Models\SystemConfig::get('quote_validity_days', 0),
            'delivery_days' => \App\Models\SystemConfig::get('quote_delivery_days', 0),
            'payment_method' => \App\Models\SystemConfig::get('quote_payment_method', ''),
            'notes' => \App\Models\SystemConfig::get('quote_notes', ''),
        ];
        return view('quotes.index', compact('brands', 'deviceTypes', 'quotes', 'config'));
    }

    public function download(Quote $quote)
    {
        $quote->load(['client', 'equipment.brand', 'equipment.deviceModel']);
        
        $logoPath = public_path('images/LOGO3.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // Fallback for missing descriptions
        if (is_array($quote->sections)) {
            $sections = $quote->sections;
            $modified = false;
            foreach ($sections as &$section) {
                if (isset($section['items']) && is_array($section['items'])) {
                    foreach ($section['items'] as &$item) {
                        if (($item['type'] ?? '') === 'service' && empty($item['full_desc'])) {
                            $dbService = null;
                            if (!empty($item['service_id'])) {
                                $dbService = \App\Models\Service::find($item['service_id']);
                            } else {
                                $dbService = \App\Models\Service::where('name', $item['desc'])
                                    ->when(!empty($item['category']), function($q) use ($item) {
                                        return $q->where('category', $item['category']);
                                    })
                                    ->when(!empty($item['price']), function($q) use ($item) {
                                        return $q->where('price', $item['price']);
                                    })
                                    ->first();
                            }

                            if ($dbService && !empty($dbService->description)) {
                                $item['full_desc'] = $dbService->description;
                                $modified = true;
                            }
                        }
                    }
                }
            }
            if ($modified) {
                $quote->sections = $sections;
            }
        }

        $globalConfig = [
            'terms' => \App\Models\SystemConfig::get('quote_terms', ''),
            'show_product_code' => \App\Models\SystemConfig::get('quote_show_product_code', 'no'),
            'discriminate_iva' => \App\Models\SystemConfig::get('quote_discriminate_iva', 'no'),
            'request_signature' => \App\Models\SystemConfig::get('quote_request_signature', 'yes'),
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('quotes.pdf', compact('quote', 'logoBase64', 'globalConfig'));
        return $pdf->stream('Cotizacion_' . $quote->quote_number . '.pdf');
    }

    public function store(Request $request)
    {
        \Log::info('Datos recibidos en QuoteController:', $request->all());
        try {
            $data = $request->validate([
                'client_id' => 'required|exists:clients,id',
                'equipment_id' => 'nullable|exists:equipment,id',
                'sections' => 'required|array',
                'subtotal' => 'required|numeric',
                'tax' => 'required|numeric',
                'total' => 'required|numeric',
                'validity_days' => 'nullable|integer',
                'delivery_days' => 'nullable|integer',
                'payment_method' => 'nullable|string',
                'notes' => 'nullable|string',
                'status' => 'nullable|string',
            ]);

            if ($request->quote_id) {
                $quote = Quote::findOrFail($request->quote_id);
                $quote->update($data);
            } else {
                $lastQuote = Quote::latest()->first();
                $nextId = $lastQuote ? $lastQuote->id + 1 : 1;
                $data['quote_number'] = 'COT-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
                if (!isset($data['status'])) {
                    $data['status'] = 'draft';
                }
                $quote = Quote::create($data);
            }

            return response()->json([
                'success' => true,
                'quote_id' => $quote->id,
                'quote_number' => $quote->quote_number,
                'status' => $quote->status
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación: ' . implode(', ', \Illuminate\Support\Arr::flatten($e->errors()))
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error interno: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Quote $quote)
    {
        try {
            $quote->delete();
            return response()->json([
                'success' => true,
                'message' => 'Cotización eliminada correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ], 500);
        }
    }
}
