<?php

namespace App\Http\Livewire\Boat\Boat;

use App\Models\boat\boatModel;
use Livewire\Component;

class Create extends Component
{

    public $id = null, $boat = null;
    public $form = [
        'name' => null,
        'number_plate' => null,
        'status' => true,
        'extra_data' => [],
        'company_id' => null,
        'description' => null
    ];


    public function mount()
    {
        if (!$this->id) {
            $this->form['company_id'] = auth()->user()->company_id;
            $this->form['user_id'] = auth()->user()->id;

        } else {
            $this->boat = boatModel::find($this->id);
            $this->form = $this->boat->toArray();


        }

    }

    public function render()
    {
        return view('livewire.boat.boat.create');
    }





    public function store()
    {

        $rules = [
            'form.name' => 'required',
            'form.number_plate' => 'required',
            'form.company_id' => 'required',
            'form.user_id' => 'required',
        ];

        $this->validate($rules);

        $form = $this->form;
        if ($this->boat) {
            $this->boat->update($form);
            $msg = 'Barco actualizado correctamente';

        } else {
            boatModel::create($form);
            $msg = 'Barco creado correctamente';
        }


        return redirect()->route('boats.index')->with('message', $msg);

    }
}
