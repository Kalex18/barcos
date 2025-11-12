<?php

namespace App\Http\Livewire\Boat\Part;

use App\Models\boat\partModel;
use Livewire\Component;

class ModalCreate extends Component
{

    protected $listeners = ['openModalPart'];

    public $part = null, $boat_id = null;

    public $form = [
        'name' => null,
        'description' => null,
        'company_id' => null,
        'category_id' => null,
        'boat_id' => null,
        'extra_fields' => [],
        'status' => true,

    ];
    public function render()
    {
        return view('livewire.boat.part.modal-create');
    }


    public function openModalPart($category_id, $id = null, )
    {
        $this->reset('form');
        $this->resetValidation();
        $this->form['boat_id'] = $this->boat_id;

        if ($id) {

            $this->part = partModel::find($id);
            $this->form = $this->part->toArray();

        } else {
            $this->form['company_id'] = auth()->user()->company_id;
            $this->form['category_id'] = $category_id;

        }
        return $this->dispatch('open-ModalPart');

    }

    public function Store()
    {
        $form = $this->form;
        if ($this->part) {
            $this->part->update($this->form);
        } else {
            partModel::create($form);
        }
        $this->dispatch('getCategories', $form['category_id']);
        $this->dispatch('close-ModalPart');

    }
}
