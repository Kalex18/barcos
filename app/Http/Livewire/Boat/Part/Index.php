<?php

namespace App\Http\Livewire\Boat\Part;

use App\Models\boat\partCategoryModel;
use Livewire\Component;

class Index extends Component
{

    protected $listeners = ['getCategories'];
    public $categories = [];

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


        $this->categories = partCategoryModel::with('parts')->where('boat_id', $this->boat_id)->get();
        $this->activeCategoryId = $activeCategoryId;
    }
}
