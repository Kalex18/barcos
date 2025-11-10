<div class="row clearfix">
    <div class="col-lg-12">
        <div class="card">
            <div class="header d-flex justify-content-between align-items-center">
                <h2>Menús del Sistema</h2>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" onclick="agregarrow();">
                            <i class="fa fa-fw fa-plus"></i> Nuevo Menú
                        </a>
                    </div>
                </div>
            </div>

            <div class="body">
                <div  class="list-group" 
                    wire:sortable="updateMenus" 
                    wire:sortable-group="updateMenusGroups" 
                    wire:sortable.options="{ animation: 50 }" 
                    id="{{ $identificador }}">

                    @foreach ($menus as $menu)
                        <div wire:sortable.item="{{ $menu->id }}" wire:key="group-{{ $menu->id }}" class="list-group-item">
                            @livewire('menu.item', ['modulos'=>$modulos, 'menu' => $menu, 'submenus' => $menu->submenus], key('menu-1-'.$menu->id))

                            @if($menu->submenus->count())
                                <ul id="submenu-{{ $menu->id }}" class="list-group collapse {{ $collapsed ? 'show' : '' }}" 
                                    wire:sortable-group.item-group="{{ $menu->id }}" wire:sortable-group.options="{ animation: 100 }">
                                    
                                    @foreach ($menu->submenus as $submenu)
                                        <li wire:sortable-group.item="{{ $submenu->id }}" wire:key="task-{{ $submenu->id }}" class="list-group-item">
                                            @livewire('menu.item', ['modulos'=>$modulos, 'menu' => $submenu, 'submenus' => $submenu->submenus3], key('menu-2-'.$submenu->id))

                                            @if($submenu->submenus3->count())
                                                <ul id="submenu-{{ $submenu->id }}" class="list-group collapse {{ $collapsed ? 'show' : '' }}" 
                                                    wire:sortable-group.item-group="{{ $submenu->id }}" wire:sortable-group.options="{ animation: 100 }">
                                                    
                                                    @foreach ($submenu->submenus3 as $submenu3)
                                                        <li wire:sortable-group.item="{{ $submenu3->id }}" wire:key="task-{{ $submenu3->id }}" class="list-group-item">
                                                            @livewire('menu.item', ['modulos'=>$modulos,  'menu' => $submenu3, 'submenus' => []], key('menu-3-'.$submenu3->id))
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach 
                                </ul>
                            @endif 
                        </div>
                    @endforeach
                </div>  

                <div class="form-group d-flex gap-2 mt-3">
                  {{--   <x-button-new-menu></x-button-new-menu> --}}
                    <button wire:click="toggleCollapsed" wire:loading.attr="disabled" class="btn btn-sm btn-warning">
                        <div wire:loading wire:target="toggleCollapsed" class="text-center">
                            <div class="spinner-border spinner-border-sm" role="status"></div>
                        </div>
                        {{ $collapsed ? 'Contraer Todos' : 'Expandir Todos' }}
                    </button>
                </div>
            </div>        
        </div>
    </div>
</div>
