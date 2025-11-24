<div>
    <div class="modal fade" id="ModalPartCategory" tabindex="-1" aria-labelledby="ModalPartCategoryLabel" aria-hidden="true"
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-height: 80vh;" x-data="modalMachineCreate">
            <form class="modal-content" wire:submit.prevent="Store">

                <div class="modal-header">
                    <h5 class="modal-title" id="ModalPartCategoryLabel">Máquina</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body row g-3">
                    <div class="panel panel-primary">
                        <div class="tab-menu-heading border-bottom-0">
                            <div class="tabs-menu ">
                                <!-- Tabs -->
                                <ul class="nav panel-tabs">
                                    <li><a href="#tabx" class=" me-1 text-default my-1 active"
                                            data-bs-toggle="tab">Principal
                                        </a></li>
                                    <li><a href="#taby" data-bs-toggle="tab" class="me-1 text-default my-1 ">Otros
                                            datos</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="panel-body tabs-menu-body">
                            <div class="tab-content">
                                <div class="tab-pane active " id="tabx">

                                    <div class="row">


                                        <div class="col-md-6">
                                            <label class="form-label">Nombre</label>
                                            <input type="text" class="form-control" wire:model.defer="form.name">
                                            @error('form.name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>


                                        <div class="col-md-6">
                                            <label class="form-label">Modelo</label>
                                            <input type="text" class="form-control" wire:model.defer="form.model">
                                            @error('form.model')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Serial</label>
                                            <input type="text" class="form-control" wire:model.defer="form.serial">
                                            @error('form.serial')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tipo</label>
                                            <input type="text" class="form-control" wire:model.defer="form.type">
                                            @error('form.type')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Descripción</label>
                                            <input type="text" class="form-control"
                                                placeholder="Ingrese una descripción"
                                                wire:model.defer="form.description">
                                            @error('form.description')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>


                                        <div class="col-md-6 mt-3" wire:ignore>
                                            <label class="form-check-label" for="status">Departamento</label>

                                            <select x-ref="selectize_departament"></select>
                                            @error('form.departament_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="status"
                                                    wire:model="form.status">
                                                <label class="form-check-label" for="status">Activo</label>
                                            </div>
                                            @error('form.status')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane " id="taby">
                                    <div>

                                        <div class="row fw-semibold text-muted mb-2">
                                            <div class="col-md-5">Nombre del campo</div>
                                            <div class="col-md-5">Valor</div>
                                            <div class="col-md-2">Acción</div>
                                        </div>

                                        <template x-for="(field, i) in extra_fields" :key="i">
                                            <div class="row g-2 mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" placeholder="Clave"
                                                        x-model="field.clave">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" placeholder="Valor"
                                                        x-model="field.valor">
                                                </div>
                                                <div class="col-md-2 d-grid">
                                                    <button type="button" class="btn btn-outline-danger"
                                                        @click="removeField(i)">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </template>

                                        <div class="mb-3">
                                            <button type="button" class="btn btn-outline-primary" @click="addField">
                                                <i class="fa fa-plus"></i> Añadir campo
                                            </button>
                                        </div>


                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>

            </form>
        </div>
    </div>
</div>
