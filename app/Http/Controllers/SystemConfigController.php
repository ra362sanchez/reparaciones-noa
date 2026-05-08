<?php
namespace App\Http\Controllers;
use App\Models\SystemConfig;
use Illuminate\Http\Request;
class SystemConfigController extends Controller
{
    public function index()
    {
        $config = [
            'country'       => SystemConfig::get('country', 'México'),
            'currency'      => SystemConfig::get('currency', 'Peso ($)'),
            'timezone'      => SystemConfig::get('timezone', 'America/Mexico_City'),
            'language'      => SystemConfig::get('language', 'Español'),
            'company_name'  => SystemConfig::get('company_name', ''),
            'address'       => SystemConfig::get('address', ''),
            'city'          => SystemConfig::get('city', ''),
            'website'       => SystemConfig::get('website', ''),
            'email'         => SystemConfig::get('email', ''),
            'phone'         => SystemConfig::get('phone', ''),
            'rfc'           => SystemConfig::get('rfc', ''),
            'fiscal_start'  => SystemConfig::get('fiscal_start', ''),
            'fiscal_address'=> SystemConfig::get('fiscal_address', ''),
        ];
        return view('sistema.config.index', compact('config'));
    }

    public function update(Request $request)
    {
        $fields = [
            'country','currency','timezone','language',
            'company_name','address','city','website','email','phone',
            'rfc','fiscal_start','fiscal_address',
        ];
        foreach ($fields as $field) {
            SystemConfig::set($field, $request->input($field));
        }
        return back()->with('success', 'Configuración guardada con éxito.');
    }
}
