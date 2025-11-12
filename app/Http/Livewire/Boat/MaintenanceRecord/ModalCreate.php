<?php

namespace App\Http\Livewire\Boat\MaintenanceRecord;

use App\Models\boat\maintenanceRecordModel;
use App\Models\boat\partModel;
use Livewire\Component;
use Carbon\Carbon;

class ModalCreate extends Component
{


    protected $listeners = ['openModalMaintenance'];
    public $maintenance = null;

    public $parts = [];
    public $form = [
        'description' => null,
        'date' => null,
        'part_id' => null
    ];
    public function render()
    {
        return view('livewire.boat.maintenance-record.modal-create');
    }

    public function openModalMaintenance($boat_id, $id = null, )
    {
        $this->reset('form');
        $this->resetValidation();

        $this->parts = partModel::with('category')
            ->where('boat_id', $boat_id)
            ->where('company_id', auth()->user()->company_id)->get(['id', 'category_id', 'name', 'model', 'serial', 'type'])->toArray();
        /* 

                dd($this->parts); */
        if ($id) {
            $this->maintenance = maintenanceRecordModel::find($id);
            $this->form = $this->maintenance->toArray();
            $this->form['date'] = Carbon::parse($this->maintenance->date)->format('Y-m-d');

        } else {

            $this->form['date'] = Carbon::today()->format('Y-m-d');
            $this->form['company_id'] = auth()->user()->company_id;
            $this->form['boat_id'] = $boat_id;
            $this->form['user_id'] = auth()->user()->id;


        }
        return $this->dispatch('open-ModalMaintenance');

    }

    public function Store()
    {
        $form = $this->form;

        $form['date']  = Carbon::parse($this->form['date'])
            ->setTimeFrom(Carbon::now())
            ->format('Y-m-d H:i:s');
        if ($this->maintenance) {
            $this->maintenance->update($form);
        } else {
            maintenanceRecordModel::create($form);
        }
        $this->dispatch('updatingSearchMaintenance');

        $this->dispatch('close-ModalMaintenance');
    }
}
