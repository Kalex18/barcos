<?php

namespace App\Http\Livewire\Boat\PartCategory;

use App\Models\boat\partCategoryModel;
use App\Models\departamentModel;
use Livewire\Component;

class ModalCreate extends Component
{


    protected $listeners = ['openModalPartCategory'];
    public $partCategory = null, $departaments = [];
    public $form = [
        'name' => null,
        'description' => null,
        'company_id' => null,
        'boat_id' => null,
        'status' => true,
        'extra_fields' => [],
        'departament_id'=>null,


    ];

    public function render()
    {
        return view('livewire.boat.part-category.modal-create');
    }



    public function openModalPartCategory($boat_id, $id = null)
    {
        $this->reset('form');
        $this->resetValidation();

        $this->departaments = departamentModel::where('company_id', auth()->user()->company_id)->get()->toArray();
        if ($id) {

            $this->partCategory = partCategoryModel::find($id);

            $this->form = $this->partCategory->toArray();

        } else {
            $this->form['company_id'] = auth()->user()->company_id;
            $this->form['boat_id'] = $boat_id;


        }


        return $this->dispatch('open-ModalPartCategory');
    }


    public function Store()
    {


        $form = $this->form;
        if ($this->partCategory) {
            $this->partCategory->update($this->form);
        } else {
            partCategoryModel::create($form);
        }
        $this->dispatch('getCategories');
        $this->dispatch('close-ModalPartCategory');


    }
}
