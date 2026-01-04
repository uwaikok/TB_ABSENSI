<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $email = "info@jayaseslalu.com"; // Variabel 1
        $phone = "+6281234567890"; // Variabel 2

        return view('contact', compact('email', 'phone'));
    }
}