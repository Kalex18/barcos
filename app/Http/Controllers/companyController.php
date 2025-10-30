<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class companyController extends Controller
{
    //


    public function index()
    {

        return view('controllers.company.index');
    }


    public function create()
    {

        return view('controllers.company.create');
    }


    public function edit($id)
    {
        $company_id = decrypt($id);
        return view('controllers.company.create', compact('company_id'));
    }
}
