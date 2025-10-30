<div>
    <div class="row row-sm">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card box-shadow-0">

                <div class="card-body">
                    <form wire:submit.prevent="store">

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Nombre Completo</label>
                                <input type="text" class="form-control" placeholder="Ingrese nombre completo"
                                    wire:model.defer="form.full_name">
                                @error('form.full_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" placeholder="Ingrese número de teléfono"
                                    wire:model.defer="form.phone">
                                @error('form.phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Identificación</label>
                                <input type="text" class="form-control"
                                    placeholder="Ingrese número de identificación"
                                    wire:model.defer="form.identification">
                                @error('form.identification')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group col-md-6">
                                <label>Tipo de indentificacion</label>
                                <select class="form-control" wire:model.defer="form.identification_type">
                                    <option value="">Seleccione</option>
                                    @foreach ($idnTypes as $idnType)
                                        <option value="{{ $idnType->id }}">{{ $idnType->name }}</option>
                                    @endforeach
                                </select>
                                @error('form.identification_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Contraseña</label>
                                <input type="password" class="form-control" placeholder="Ingrese contraseña"
                                    wire:model.defer="form.password">
                                @error('form.password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Empresa</label>
                                <select class="form-control" wire:model.defer="form.company_id">
                                    <option value="">Seleccione empresa</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}">{{ $company->full_name }}</option>
                                    @endforeach
                                </select>
                                @error('form.company_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Rol</label>
                                <select class="form-control" wire:model.defer="form.rol_id">
                                    <option value="">Seleccione rol</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                @error('form.rol_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <div class="custom-checkbox custom-control mt-4">
                                    <input type="checkbox" class="custom-control-input" id="status"
                                        wire:model="form.status">
                                    <label for="status" class="custom-control-label">Activo</label>
                                </div>
                                @error('form.status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="text-right mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save mr-1"></i> Guardar
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
