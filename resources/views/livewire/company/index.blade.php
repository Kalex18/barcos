<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card custom-card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <a class="btn  btn-primary" href="{{ route('companies.create') }}">Nueva compañia</a>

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
                                <th wire:click="sortBy('full_name')" style="cursor:pointer">
                                    Nombre Completo
                                    @if ($sortField == 'full_name')
                                        <i class="fa fa-sort-{{ $sortDirection == 'asc' ? 'up' : 'down' }}"></i>
                                    @endif
                                </th>
                                <th>Identificación</th>
                                <th>Teléfono</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($companies as $company)
                                <tr>
                                    <td>{{ $company->id }}</td>
                                    <td>{{ $company->full_name }}</td>
                                    <td>{{ $company->identification }}</td>
                                    <td>{{ $company->phone }}</td>

                                    <td class="text-center">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ route('companies.edit', encrypt($company->id)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger"
                                            wire:click="deletecompany({{ $company->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-3">
                                        No se encontraron usuarios.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Mostrando {{ $companies->firstItem() }} - {{ $companies->lastItem() }} de
                        {{ $companies->total() }}
                        registros
                    </div>
                    <div>
                        {{ $companies->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
