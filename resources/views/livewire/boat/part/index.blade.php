<div class="row row-sm">
    <div class="col-lg-12">
        <div class="card custom-card">


            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <button class="btn btn-primary"
                    onclick="Livewire.dispatch('openModalPartCategory', { boat_id: {{ $boat_id }} });">
                    Nueva Categoría
                </button>

                {{--    <div class="d-flex align-items-center gap-2">
                    <input type="text" class="form-control form-control-sm" placeholder="Buscar..."
                        wire:model.live.debounce.500ms="search" style="width: 200px;">
                    <select class="form-select form-select-sm" wire:model="perPage" style="width: 80px;">
                        <option value="10">10</option>
                        <option value="20">20</option>
                        <option value="50">50</option>
                    </select>
                </div> --}}
            </div>


            <div class="card-body">
                <div class="accordion" id="accordionCategorias">

                    @foreach ($categories as $category)
                        <div class="accordion-item mb-2 border-0 shadow-sm rounded-3">
                            <h2 class="accordion-header d-flex justify-content-between align-items-center"
                                id="headingCat{{ $category->id }}">
                                <div class="d-flex w-100">
                                    <button class="accordion-button collapsed bg-light flex-grow-1 text-start"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCat{{ $category->id }}"
                                        aria-controls="collapseCat{{ $category->id }}"
                                        aria-expanded="{{ $activeCategoryId == $category->id ? 'true' : 'false' }}">
                                        <i class="fa fa-folder text-warning me-2"></i>
                                        <strong>{{ $category->name }}</strong>
                                    </button>

                                    <!-- Botón de editar categoría -->
                                    <div class=" d-flex align-items-center bg-light border-start">
                                        <button type="submit"
                                            onclick="Livewire.dispatch('openModalPartCategory', { id:{{ $category->id }}, boat_id : {{ $boat_id }} })"
                                            class="btn btn-lg px-4 py-2  fw-semibold shadow-sm">
                                            <i class="fa fa-fw fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
                            </h2>

                            <div id="collapseCat{{ $category->id }}" class="accordion-collapse collapse   {{ $activeCategoryId == $category->id ? 'show' : '' }}"
                                aria-labelledby="headingCat{{ $category->id }}" data-bs-parent="#accordionCategorias">
                                <div class="accordion-body">

                                    <!-- PIEZAS -->


                                    <div class="list-group list-group-flush">

                                        @foreach ($category->parts as $part)
                                            <div
                                                class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fa fa-cog text-secondary me-2"></i>
                                                    <span class="fw-semibold">{{ $part->name }}</span>
                                                    <small class="text-muted d-block">{{ $part->description }}</small>
                                                </div>
                                                <div>

                                                    @if ($part->status)
                                                        <span class="badge bg-success me-2"> Activa </span>
                                                    @else
                                                        <span class="badge bg-secondary me-2">Inactiva</span>
                                                    @endif

                                                    <button class="btn btn-sm btn-outline-primary me-1"
                                                        onclick="Livewire.dispatch('openModalPart', { id:{{ $part->id }} , category_id: {{ $category->id }} })">
                                                        <i class="fa fa-edit"></i>
                                                    </button>

                                                    <button class="btn btn-sm btn-outline-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach


                                    </div>

                                    <!-- BOTÓN AÑADIR PIEZA -->
                                    <div class="text-end mt-3">
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                            onclick="Livewire.dispatch('openModalPart', { category_id: {{ $category->id }} })">
                                            <i class="fa fa-plus me-1"></i> Añadir Pieza
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach




                </div>
            </div>

            {{--  <div class="card-body">
                <div class="accordion" id="accordionCategorias">

                    <!-- CATEGORÍA 1 -->
                    <div class="accordion-item mb-2 border">
                        <h2 class="accordion-header" id="headingCat1">
                            <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseCat1" aria-expanded="false" aria-controls="collapseCat1">
                                <i class="fa fa-folder text-warning me-2"></i>
                                <strong>Motor</strong>
                            </button>
                        </h2>
                        <div id="collapseCat1" class="accordion-collapse collapse" aria-labelledby="headingCat1"
                            data-bs-parent="#accordionCategorias">
                            <div class="accordion-body">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fa fa-cog text-secondary me-2"></i>
                                            <span class="fw-semibold">Bujía</span>
                                            <small class="text-muted d-block">Pieza esencial del sistema de
                                                encendido</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-success me-2">Activa</span>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fa fa-cog text-secondary me-2"></i>
                                            <span class="fw-semibold">Filtro de Aceite</span>
                                            <small class="text-muted d-block">Filtra impurezas del aceite del
                                                motor</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-secondary me-2">Inactiva</span>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="fa fa-plus"></i> Añadir Pieza
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CATEGORÍA 2 -->
                    <div class="accordion-item mb-2 border">
                        <h2 class="accordion-header" id="headingCat2">
                            <button class="accordion-button collapsed bg-light" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseCat2" aria-expanded="false" aria-controls="collapseCat2">
                                <i class="fa fa-folder text-warning me-2"></i>
                                <strong>Eléctrico</strong>
                            </button>
                        </h2>
                        <div id="collapseCat2" class="accordion-collapse collapse" aria-labelledby="headingCat2"
                            data-bs-parent="#accordionCategorias">
                            <div class="accordion-body">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fa fa-bolt text-warning me-2"></i>
                                            <span class="fw-semibold">Batería</span>
                                            <small class="text-muted d-block">Proporciona energía al sistema
                                                eléctrico</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-success me-2">Activa</span>
                                            <button class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-3">
                                    <button class="btn btn-sm btn-outline-success">
                                        <i class="fa fa-plus"></i> Añadir Pieza
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div> --}}
        </div>
    </div>
</div>
