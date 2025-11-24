<?php

namespace App\Http\Livewire\Boat\Part;

use App\Models\boat\partCategoryModel;
use App\Models\departamentModel;
use Livewire\Component;

class Index extends Component
{

    protected $listeners = ['getCategories'];
    public $categories = [], $departaments = [];

    public $boat_id = null, $activeCategoryId = null;



    public function mount()
    {
        $this->getCategories();
    }
    public function render()
    {

        return view('livewire.boat.part.index');
    }

    public function getCategories($activeCategoryId = null)
    {

        $this->departaments = departamentModel::where('company_id', auth()->user()->company->id)->get()->toArray();
        $this->categories = partCategoryModel::with('parts')->where('boat_id', $this->boat_id)->get();
        $this->activeCategoryId = $activeCategoryId;
    }
}
