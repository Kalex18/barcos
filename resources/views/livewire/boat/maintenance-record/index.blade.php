<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card custom-card">


            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
               <button class="btn  btn-primary"  onclick="Livewire.dispatch('openModalMaintenance', { boat_id: {{ $boat_id }} });">Nuevo Registro</button> 

                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Buscar..."
                        wire:model.live.debounce.500ms="search" style="width: 200px;">
                    <select class="form-select form-select-sm" wire:model="perPage" style="width: 80px;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table border text-nowrap text-md-nowrap">
                        <thead>
                            <tr>

                                <th wire:click="sortBy('full_name')" style="cursor:pointer">
                                    Fecha
                                    @if ($sortField == 'date')
                                        <i class="fa fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Description</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($datas as $data)
                                <tr>
                                    <td>{{ $data->date }}</td>
                                    <td>{{ $data->description }}</td>
                               
                                    <td class="text-center">
                                     <a class="btn btn-sm btn-primary"
                                            onclick="Livewire.dispatch('openModalMaintenance', { boat_id: {{ $boat_id }},id:{{ $data->id }} });">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                  {{--       <button class="btn btn-sm btn-danger"
                                            wire:click="deletedata({{ $data->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>  --}}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        No se encontraron mantenimientos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Mostrando {{ $datas->firstItem() }} - {{ $datas->lastItem() }} de {{ $datas->total() }}
                        registros
                    </div>
                    <div>
                        {{ $datas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
