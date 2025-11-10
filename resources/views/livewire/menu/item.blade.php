<div class="pb-3">
    <div class="d-flex justify-content-between align-items-center">
        @if ($menu['level'] == 1)
            <a class="btn btn-dark btn-sm text-white" wire:sortable.handle><i class="fa fa-arrows"></i></a>
        @elseif($menu['level'] == 2 || $menu['level'] == 3)
            <a class="btn btn-info btn-sm text-white" wire:sortable-group.handle><i class="fa fa-arrows"></i></a>
        @endif

        <input type="text" class="form-control" wire:model="menu.menu" placeholder="Nombre de Menu" />
        <input type="text" class="form-control" wire:model="menu.ruta" placeholder="Ruta de Menu" />
        <input type="text" class="form-control" wire:model="menu.icono" placeholder="Icono de Menu" />
        {{-- 
        <x-button-save methodName="save"></x-button-save> --}}

        @if ($menu['level'] == 1 || $menu['level'] == 2)
            @if ($menu['level'] == 1 && count($menu['submenus'] ?? []))
                <a href="#submenu-{{ $menu['id'] }}" class="btn btn-sm btn-info" data-toggle="collapse"
                    title="Expandir">
                    <i class="fa fa-arrows-v"></i>
                </a>
            @elseif ($menu['level'] == 2 && count($menu['submenus3'] ?? []))
                <a href="#submenu-{{ $menu['id'] }}" class="btn btn-sm btn-danger" data-toggle="collapse"
                    title="Expandir">
                    <i class="fa fa-arrows-v"></i>
                </a>
            @else
                {{--    <x-button-delete methodName="deleteMenu"></x-button-delete> --}}
            @endif
            {{--    <x-button-new-menu></x-button-new-menu> --}}
        @else
            {{--   <x-button-delete methodName="deleteMenu"></x-button-delete> --}}
        @endif
    </div>
</div>
