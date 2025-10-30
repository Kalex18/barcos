<?php

namespace App\Http\Livewire\User;

use App\Models\companyModel;
use App\Models\identificationTypeModel;
use App\Models\rolModel;
use App\Models\User;
use Hash;
use Livewire\Component;

class Create extends Component
{

    public $id, $user;
    public $roles = [], $companies = [], $idnTypes=[];
    public $form = [
        'full_name' => null,
        'phone' => null,
        'identification' => null,
        'identification_type' => null,
        'password' => null,
        'company_id' => null,
        'rol_id' => null,
        'status' => true,
        'extra_data' => [],
    ];



    public function mount()
    {

        $this->roles = rolModel::whereNotIn('id', [1])->get();
        $this->companies = companyModel::get(['id', 'full_name']);
        $this->idnTypes = identificationTypeModel::get(['id', 'name']);



        if ($this->id) {
            $this->user = User::find($this->id);
            $this->form = $this->user->toArray();
            $this->form['password'] = null;

        }

    }
    public function render()
    {
        return view('livewire.user.create');
    }


    public function store()
    {

        $rules = [
            'form.full_name' => 'required',
            'form.identification' => 'required',
            'form.company_id' => 'required',
            'form.rol_id' => 'required',

        ];

        $this->validate($rules);

        $form = $this->form;
        if ($this->user) {
            if (!$this->form['password']) {
                $this->form['password'] = Hash::make($form['password']);
            }

            $this->user->update($form);
            $msg='Compañia actualizada correctamente';

        } else {
            //si no se define una contraseña la contraseña sera la identificacion
            if (!$this->form['password']) {
                $this->form['password'] = Hash::make($form['identification']);
            }
            User::create($form);
            $msg='Compañia creada correctamente';
        }


        return redirect()->route('users.index')->with('message', $msg);

    }
}
