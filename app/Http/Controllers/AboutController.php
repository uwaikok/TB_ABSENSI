<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $companyName = "PT Jaya Selalu"; // Variabel 1
        $sinceYear = 2025; // Variabel 2

        return view('about', compact('companyName', 'sinceYear'));
    }
}