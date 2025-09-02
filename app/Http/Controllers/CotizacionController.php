<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\CotizacionMail;
use Illuminate\Support\Facades\Mail;

class CotizacionController extends Controller
{
    public function index()
    {
        return view('cotizacion.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email',
            'phone'       => 'required',
            'fecha'       => 'required|date',
            'origin'      => 'required|string',
            'destination' => 'required|string',
            'articulos'   => 'required|integer',
        ]);

        // Enviar correo al cliente y copia a ventas
        Mail::to($data['email'])
            ->cc('ventas@cargatel.com.mx')
            ->send(new CotizacionMail($data));

        return back()->with('success', '✅ Tu cotización ha sido enviada correctamente.');
    }
}
