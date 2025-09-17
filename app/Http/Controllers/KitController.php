<?php

namespace App\Http\Controllers;

use App\Models\Kit;
use Illuminate\Http\Request;

class KitController extends Controller
{
    public function index()
    {
        $name = Kit::getName();
        return view('kit', compact('name'));
    }

    public function home()
    {
        return 'this is home page';
    }
}
