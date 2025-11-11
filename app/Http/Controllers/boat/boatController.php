<?php

namespace App\Http\Controllers\boat;

use App\Http\Controllers\Controller;
use App\Models\boat\boatModel;
use Illuminate\Http\Request;

class boatController extends Controller
{

    public function index()
    {
        return view('controllers.boat.boat.index');
    }


    public function create()
    {
        return view('controllers.boat.boat.create');

    }

    public function edit($id)
    {
        $id = decrypt($id);
        return view('controllers.boat.boat.create', compact('id'));
    }
    public function show($id)
    {
        $boat_id = decrypt($id);
        $boat = boatModel::find($boat_id);
        return view('controllers.boat.boat.show', compact('boat'));
    }
}
