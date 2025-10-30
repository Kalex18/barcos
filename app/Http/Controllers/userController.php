<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class userController extends Controller
{
    //


    public function index()
    {
        return view('controllers.user.index');
    }


    public function create()
    {
        return view('controllers.user.create');
    }

    public function edit($id)
    {

        $id = decrypt($id);
        return view('controllers.user.create', compact('id'));
    }

}
