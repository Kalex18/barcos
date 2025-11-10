<?php

namespace App\Http\Controllers\boat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class boatController extends Controller
{

    public function index()
    {
        return view('controllers.boat.boat.index');
    }


    public function create(){
        return view('controllers.boat.boat.create');

    }
}
