<?php

namespace App\Http\Livewire\Boat\MaintenanceRecord;

use App\Models\boat\maintenanceRecordModel;
use Livewire\Component;
use Carbon\Carbon;

class ModalCreate extends Component
{


    protected $listeners=['openModalMaintenance'];
    public $maintenance = null;

    public $form = [];
    public function render()
    {
        return view('livewire.boat.maintenance-record.modal-create');
    }

    public function openModalMaintenance($boat_id, $id = null, )
    {
        $this->reset('form');
        $this->resetValidation();

        if ($id) {
            $this->maintenance = maintenanceRecordModel::find($id);
            $this->form = $this->maintenance->toArray();
            $this->form['date'] = Carbon::parse($this->maintenance->date)->format('Y-m-d');

        } else {
            $this->form['company_id'] = auth()->user()->company_id;
            $this->form['boat_id'] = $boat_id;
            $this->form['user_id'] = auth()->user()->id;
            

        }
        return $this->dispatch('open-ModalMaintenance');

    }

     public function Store()
    {
        $form = $this->form;
        if ($this->maintenance) {
            $this->maintenance->update($this->form);
        } else {
            maintenanceRecordModel::create($form);
        }
       /*  $this->dispatch('getCategories', $form['category_id']);
        $this->dispatch('close-ModalPart'); */

    }
}
