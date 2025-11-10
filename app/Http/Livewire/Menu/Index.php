<?php

namespace App\Http\Livewire\Menu;

use App\Models\menuModel;
use Livewire\Component;

class Index extends Component
{

    public $menus;
    public $collapsed = true;
    public $identificador = null, $modulos = [];
    protected $listeners = ['getMenus', 'agregarMenu', 'quitarMenu'];

    public function render()
    {
        return view('livewire.menu.index');
    }


    public function mount()
    {
        $this->getMenus();

        /*   $this->modulos = moduloModel::all(); */
    }

    public function getMenus()
    {
        $this->menus = menuModel::with('submenus.submenus3')
            ->where('level', 1)
            ->orderBy('order')
            ->get();
    }


    public function toggleCollapsed()
    {
        $this->collapsed = !$this->collapsed;

    }

    public function updateMenusGroups($datos)
    {
        $datos = $this->procesarMenusNiveles($datos);
        return $this->updateMenus($datos);
    }

    public function nuevoMenu()
    {
        $menuNuevo = new menuModel();
        $menuNuevo->menu = '';
        $menuNuevo->level = 1;
        $menuNuevo->save();
        $this->menus->push($menuNuevo);

    }

    public function updateMenus($datos)
    {
        if (count($datos)) {
            //ACTUALIZAR SOLO MENUS 1
            foreach ($datos as $index => $menuItem) {
                $menu = $this->menus->find($menuItem['value']);
                $menu->order = $index + 1;
                $menu->level = 1;
                $menu->menu_id = null;
                $menu->save();
                //ACTUALIZAR SOLO MENUS 2
                if (isset($menuItem['items']) && count($menuItem['items'])) {
                    foreach ($menuItem['items'] as $order2 => $menuItem2) {
                        $menu2 = $menu->submenus->find($menuItem2['value']);
                        if ($menu2 == null)
                            $menu2 = menuModel::find($menuItem2['value']);
                        $menu2->level = 2;
                        $menu2->menu_id = $menu->id;
                        $menu2->order = $order2 + 1;
                        $menu2->save();
                        //ACTUALIZAR SOLO MENUS 3
                        if (isset($menuItem2['items']) && count($menuItem2['items'])) {
                            foreach ($menuItem2['items'] as $order3 => $menuItem3) {
                                $menu3 = $menu2->submenus3->find($menuItem3['value']);
                                if ($menu3 == null)
                                    $menu3 = menuModel::find($menuItem3['value']);
                                $menu3->level = 3;
                                $menu3->menu_id = $menu2->id;
                                $menu3->order = $order3 + 1;
                                $menu3->save();
                            }
                        }
                    }
                }
            }

            return $this->dispatch('ShowToast', [
                'toast_type' => 'toast',
                'type' => 'success',
                'description' => 'Se ha guardado los cambios correctamente',
            ]);
        }
    }


    public function agregarMenu($id)
    {
        $menuNuevo = menuModel::find($id);
        $this->menus->push($menuNuevo);

    }

    public function quitarMenu($id)
    {
        $this->menus = $this->menus->filter(function ($menu) use ($id) {
            return $menu->id != $id;
        })->values(); // reindexar

    }


    function procesarMenusNiveles($arrays)
    {
        $tres_niveles = [];
        foreach ($arrays as $ind => $array_actual) {
            if (empty($tres_niveles)) {
                array_push($tres_niveles, $array_actual);  //SI EL ARRAY ESTA VACIO SOLO INGRESO EL NUEVO
            } else { //SI TIENE HIJOS PUEDE SER UN level 2 ENVIADO DESDE EL FRONT COMO level 1      
                if (isset($array_actual['items'])) { //SI TIENE ITEMS
                    $no_existe = false;
                    foreach ($tres_niveles as &$tn) { //RECORRO EL PRIMER ARRAY
                        if (isset($tn['items'])) {
                            foreach ($tn['items'] as &$el2) { //SI ESTE TIENE HIJO QUE COINCIDA CON EL VALUE DEL QUE ESTOY ITERANDO
                                if ($el2['value'] == $array_actual['value']) {
                                    $el2['items'] = $array_actual['items'];
                                    $no_existe = true;
                                    break 2;
                                }
                            }
                        }
                    }
                    if ($no_existe == false)
                        array_push($tres_niveles, $array_actual);
                }
            }
        }
        return $tres_niveles;
    }
}
