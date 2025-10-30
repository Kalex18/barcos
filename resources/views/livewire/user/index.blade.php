<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card custom-card">


            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <a class="btn  btn-primary" href="{{ route('users.create') }}">Nuevo usuario</a>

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
                                <th>Tipo ID</th>
                                <th>Empresa</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->full_name }}</td>
                                    <td>{{ $user->identification }}</td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->identification_type }}</td>
                                    <td>{{ $user->company->full_name ?? '—' }}</td>
                                    <td>{{ $user->rol->name ?? '—' }}</td>
                                    <td>
                                        @if ($user->status == 'active')
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-sm btn-primary"
                                            href="{{ route('users.edit', encrypt($user->id)) }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-danger"
                                            wire:click="deleteUser({{ $user->id }})">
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
                        Mostrando {{ $users->firstItem() }} - {{ $users->lastItem() }} de {{ $users->total() }}
                        registros
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
