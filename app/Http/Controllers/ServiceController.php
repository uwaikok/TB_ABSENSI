<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $serviceName = "Layanan Digital Marketing"; // Variabel 1
        $priceStart = "Rp 5.000.000"; // Variabel 2

        return view('services', compact('serviceName', 'priceStart'));
    }
}