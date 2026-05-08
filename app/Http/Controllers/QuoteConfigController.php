<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SystemConfig;

class QuoteConfigController extends Controller
{
    public function index()
    {
        $config = [
            'validity_days' => SystemConfig::get('quote_validity_days', 0),
            'delivery_days' => SystemConfig::get('quote_delivery_days', 0),
            'request_signature' => SystemConfig::get('quote_request_signature', 'yes'),
            'show_product_code' => SystemConfig::get('quote_show_product_code', 'no'),
            'discriminate_iva' => SystemConfig::get('quote_discriminate_iva', 'no'),
            'payment_method' => SystemConfig::get('quote_payment_method', ''),
            'notes' => SystemConfig::get('quote_notes', ''),
            'terms' => SystemConfig::get('quote_terms', ''),
        ];
        return view('quotes.config', compact('config'));
    }

    public function store(Request $request)
    {
        SystemConfig::set('quote_validity_days', $request->validity_days);
        SystemConfig::set('quote_delivery_days', $request->delivery_days);
        SystemConfig::set('quote_request_signature', $request->request_signature);
        SystemConfig::set('quote_show_product_code', $request->show_product_code);
        SystemConfig::set('quote_discriminate_iva', $request->discriminate_iva);
        SystemConfig::set('quote_payment_method', $request->payment_method);
        SystemConfig::set('quote_notes', $request->notes);
        SystemConfig::set('quote_terms', $request->terms);

        return redirect()->route('quotes.index')->with('success', 'Configuración guardada correctamente');
    }
}
