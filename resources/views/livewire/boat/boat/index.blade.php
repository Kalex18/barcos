<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card custom-card">


            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <a class="btn  btn-primary" href="{{ route('boats.create') }}">Nuevo Barco</a>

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
                                <th wire:click="sortBy('id')" style="cursor:pointer">
                                    ID
                                    @if ($sortField == 'id')
                                        <i class="fa fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>

                                <th wire:click="sortBy('number_plate')" style="cursor:pointer">
                                    Matricula
                                    @if ($sortField == 'number_plate')
                                        <i class="fa fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th wire:click="sortBy('name')" style="cursor:pointer">
                                    Nombre
                                    @if ($sortField == 'name')
                                        <i class="fa fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($datas as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->number_plate }}</td>

                                    <td>{{ $data->name }}</td>

                                    <td>
                                        @if ($data->status == 'active')
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ route('boats.edit', encrypt($data->id)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a class="btn btn-sm btn-info"
                                            href="{{ route('boats.show', encrypt($data->id)) }}">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger"
                                            wire:click="deleteUser({{ $data->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        No se encontraron registros.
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
