<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(){

        return view('profile',[
            'name'=> 'Batman',
            'nim'=> '2306144',
            'class'=>'E'

        ]
    
    );
    }
}
