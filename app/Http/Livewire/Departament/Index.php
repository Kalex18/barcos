<?php

namespace App\Http\Livewire\Departament;

use App\Models\departamentModel;
use Livewire\Component;
use Livewire\WithPagination;




class Index extends Component
{

    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $sortField = 'id';
    public $sortDirection = 'desc';

    protected $queryString = ['search', 'sortField', 'sortDirection', 'page'];


    public function render()
    {

        $authUser = auth()->user();
        $datas = departamentModel::query()
            ->where('company_id', $authUser->company_id)
            ->when($this->search, function ($query) {
                $query->where('name', 'ilike', "%{$this->search}%")
                    ->orWhere('number_plate', 'ilike', "%{$this->search}%")
                    ->orWhere('description', 'ilike', "%{$this->search}%");
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.departament.index', compact('datas'));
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


}