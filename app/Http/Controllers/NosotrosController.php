<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class NosotrosController extends Controller
{
    public function index()
    {
        // Retorna tu vista principal, cámbiala según la ruta real
        return view('nosotros.index');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        Mail::send('emails.contact', $data, function ($message) use ($data) {
            $message->to('ventas@cargatel.com.mx')
                ->subject('Nuevo mensaje: ' . ucfirst($data['subject']));
        });

        return back()->with('success', '✅ Tu mensaje ha sido enviado correctamente.');
    }
}
