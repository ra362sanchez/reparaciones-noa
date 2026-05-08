<?php

namespace App\Http\Controllers;

use App\Models\PosSetting;
use Illuminate\Http\Request;

class PosSettingController extends Controller
{
    public function index()
    {
        // Get or create a default settings row
        $settings = PosSetting::firstOrCreate([], [
            'receipt_format'       => 'thermal',
            'auto_rounding'        => false,
            'rounding_decimals'    => 2,
            'show_payment_methods' => true,
        ]);

        return view('pos.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'receipt_format'       => 'required|in:thermal,a4',
            'auto_rounding'        => 'nullable|in:0,1',
            'rounding_decimals'    => 'required|integer|min:0|max:4',
            'show_payment_methods' => 'nullable|in:0,1',
        ]);

        $settings = PosSetting::firstOrNew([]);
        $settings->receipt_format       = $request->receipt_format;
        $settings->auto_rounding        = (bool) $request->input('auto_rounding', 0);
        $settings->rounding_decimals    = $request->rounding_decimals;
        $settings->show_payment_methods = (bool) $request->input('show_payment_methods', 0);
        $settings->save();

        return redirect()->route('pos.settings.index')
            ->with('success', 'Configuración guardada con éxito.');
    }
}
