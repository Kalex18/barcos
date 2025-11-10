<?php

namespace App\Http\Livewire\Menu;

use App\Models\menuModel;
use Livewire\Component;

class Item extends Component
{



    public $menu = [], $menuCollection = [];
    public $modulos = [];


    protected $rules = [
        'menu.menu' => 'required',
        'menu.ruta' => 'required',
        'menu.icono' => 'string',
        'menu.visible' => 'sometimes',
        'menu.movil' => 'sometimes',
        'menu.tab' => 'sometimes',
        'menu.menu_home_movil' => 'sometimes',
        'menu.punto_venta_act' => 'sometimes',
        'menu.menu_trans_pesado' => 'sometimes',
        'menu.menu_operador' => 'sometimes',
        'menu.menu_socio' => 'sometimes',
        'menu.modulos.*' => 'boolean',
    ];
    public function mount($menu)
    {
        $this->menuCollection = $menu;
        $this->menu = $menu->toArray();
        $this->menu['modulos'] = $menu->modulos ?? [];


    }

    public function render()
    {
        return view('livewire.menu.item');
    }

    public function save()
    {
        $valor_adicional = $this->menu['ruta'];

        $menu = $this->menu;

        if ($this->menu['nivel'] == 2) {
            $mn_pa = $this->menuCollection->menu_padre;
            $valor_adicional = $mn_pa['ruta'] . '/' . $valor_adicional;
        }
        $this->menu['adicional'] = $valor_adicional;

        unset($menu['submenus'], $menu['submenus3'], $menu['menu_padre']);
        $this->menuCollection->update($menu);
        $this->menu = $this->menuCollection->refresh()->toArray();

        return $this->dispatch('ShowToast', [
            'toast_type' => 'toast',
            'type' => 'success',
            'description' => 'Se ha guardado los cambios correctamente',
        ]);
    }

    public function deleteMenu()
    {
        $pivoteRoles = $this->menuCollection->pivote_roles;
        if (!empty($pivoteRoles)) {
            foreach ($pivoteRoles as $pr) {
                $pr->forceDelete();
            }
        }
        $this->menuCollection->forceDelete();
        $this->dispatch('quitarMenu', $this->menuCollection->id);
        return $this->dispatch('ShowToast', [
            'toast_type' => 'toast',
            'type' => 'success',
            'description' => 'Se ha eliminado correctamente',
        ]);
    }
    public function nuevoMenu()
    {
        $menuNuevo = new menuModel();
        $menuNuevo->menu = '';
        $menuNuevo->nivel = $this->menuCollection->nivel + 1;
        $this->menuCollection->submenus()->save($menuNuevo);
        $this->dispatch('agregarMenu', $menuNuevo->id);


    }
}
