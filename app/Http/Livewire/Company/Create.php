<?php

namespace App\Http\Livewire\Company;

use App\Models\companyModel;
use App\Models\identificationTypeModel;
use Livewire\Component;

class Create extends Component
{

    public $databases = [];


    protected $casts = [
        'extra_data' => 'json',
    ];
    public $company = null, $company_id = null, $idnTypes = [];
    public $form = [
        'full_name' => null,
        'email' => null,
        'phone' => null,
        'identification' => null,
        'identification_type' => null,
        'logo' => null,
        'database_id' => Null
    ];



    public function mount()
    {
        $this->idnTypes = identificationTypeModel::get(['id', 'name']);
        if ($this->company_id) {
            $this->company = companyModel::find($this->company_id);
            $this->form = $this->company->toArray();
        }

    }
    public function render()
    {
        return view('livewire.company.create');
    }


    public function store()
    {

        $rules = [
            'form.full_name' => 'required|string|max:255',
            'form.email' => 'nullable|email|max:255',
            'form.phone' => 'nullable|string|max:20',
            'form.identification' => 'required|string|max:20',
            'form.identification_type' => 'required',
            'form.logo' => 'nullable|image|max:1024',
            'form.database_id' => 'nullable|integer',
        ];

        $this->validate($rules);
        $form = $this->form;

        if ($this->company) {
            $this->company->update($form);
            $msg = 'Copañia actualizada correctamente';
        } else {
            companyModel::create($form);
            $msg = 'Copañia creada correctamente';

        }
        return redirect()->route('companies.index')->with('message', $msg);
    }
}
