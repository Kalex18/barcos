<?php

namespace App\Http\Livewire\Departament;

use App\Models\departamentModel;
use Livewire\Component;

class Create extends Component
{

    public $id = null, $departament = null;
    public $form = [
        'code' => null,
        'name' => null,
        'description' => null,
        'status' => true,
        'company_id' => null,
        'extra_data' => [],
    ];

    public function mount()
    {
        if (!$this->id) {
            $this->form['company_id'] = auth()->user()->company_id;

        } else {
            $this->departament = departamentModel::find($this->id);
            $this->form = $this->departament->toArray();


        }

    }

    public function render()
    {
        return view('livewire.departament.create');
    }


    public function store()
    {

        $rules = [
            'form.code' => 'required',
            'form.name' => 'required',
            'form.company_id' => 'required',

        ];

        $this->validate($rules);

        $form = $this->form;
        if ($this->departament) {
            $this->departament->update($form);
            $msg = 'Barco actualizado correctamente';

        } else {
            departamentModel::create($form);
            $msg = 'Barco creado correctamente';
        }


        return redirect()->route('departaments.index')->with('message', $msg);

    }
}
