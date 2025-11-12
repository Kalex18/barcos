<?php

namespace App\Http\Livewire\Boat\MaintenanceRecord;

use App\Models\boat\maintenanceRecordModel;
use Livewire\Component;
use Livewire\WithPagination;
class Index extends Component
{

    use WithPagination;

    protected $listeners = ['updatingSearchMaintenance'];
    public $boat_id = null;
    public $search = '';
    public $perPage = 10;
    public $sortField = 'id';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'sortField', 'sortDirection', 'page', ''];



    public function updatingSearchMaintenance()
    {
        $this->resetPage();
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $datas = maintenanceRecordModel::query()
            ->with('part')
            ->where('boat_id', $this->boat_id)
            ->where('company_id', auth()->user()->company_id)

            ->when($this->search, function ($query) {
                /*   $query->where('full_name', 'ilike', "%{$this->search}%")
                      ->orWhere('phone', 'ilike', "%{$this->search}%")
                      ->orWhere('identification', 'ilike', "%{$this->search}%"); */
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);
        ;
        return view('livewire.boat.maintenance-record.index', compact('datas'));
    }
}
