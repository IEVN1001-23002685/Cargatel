<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FlotaController extends Controller
{
    public function index()
    {
        return view('flota.index');
    }
}
