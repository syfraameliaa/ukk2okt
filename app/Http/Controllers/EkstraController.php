<?php

namespace App\Http\Controllers;

use App\Models\Ekstra;
use Illuminate\Http\Request;

class EkstraController extends Controller
{
    public function ekstra(){
        $data = Ekstra:: all();
        return view('ekstra', compact('data'));
    }
}
