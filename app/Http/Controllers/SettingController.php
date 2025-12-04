<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Agrupar configuraciones para mostrarlas en pestañas
        $settings = Setting::all()->groupBy('group');
        return view('manage.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        // Manejar checkboxes no enviados (booleanos falsos)
        $booleans = Setting::where('type', 'boolean')->pluck('key');
        foreach ($booleans as $key) {
            if (!$request->has($key)) {
                Setting::where('key', $key)->update(['value' => '0']);
            }
        }

        return back()->with('success', 'Configuración actualizada correctamente.');
    }
}