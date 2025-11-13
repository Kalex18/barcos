<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class departamentController extends Controller
{
    //

    public function index (){

        return view('controllers.departament.index');
    }

    public function create (){

        return view('controllers.departament.create');
    }


     public function edit ($id){

        $id=decrypt($id);
        return view('controllers.departament.create', compact('id'));
    }
}
