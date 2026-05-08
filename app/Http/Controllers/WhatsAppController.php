<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class WhatsAppController extends Controller
{
    public function index()
    {
        // Stats (stubs — would connect to WhatsApp API in production)
        $stats = [
            'sent'      => 0,
            'available' => 30,
        ];
        // History placeholder
        $history = collect([]);
        return view('sistema.whatsapp.index', compact('stats', 'history'));
    }
}
