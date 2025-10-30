<div>
    <div class="row row-sm">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card box-shadow-0">

                <div class="card-body">
                    <form wire:submit.prevent="store">

                        <div class="row">
                            <!-- Nombre completo -->
                            <div class="form-group col-md-6">
                                <label>Nombre Completo</label>
                                <input type="text" class="form-control" placeholder="Ingrese nombre completo"
                                    wire:model.defer="form.full_name">
                                @error('form.full_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Correo electrónico -->
                            <div class="form-group col-md-6">
                                <label>Correo Electrónico</label>
                                <input type="email" class="form-control" placeholder="Ingrese correo electrónico"
                                    wire:model.defer="form.email">
                                @error('form.email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Teléfono -->
                            <div class="form-group col-md-6">
                                <label>Teléfono</label>
                                <input type="text" class="form-control" placeholder="Ingrese número de teléfono"
                                    wire:model.defer="form.phone">
                                @error('form.phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Identificación -->
                            <div class="form-group col-md-6">
                                <label>Identificación</label>
                                <input type="text" class="form-control"
                                    placeholder="Ingrese número de identificación"
                                    wire:model.defer="form.identification">
                                @error('form.identification')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Tipo de identificación -->
                            <div class="form-group col-md-6">
                                <label>Tipo de Identificación</label>
                                <select class="form-control" wire:model.defer="form.identification_type">
                                     @foreach ($idnTypes as $idnType)
                                        <option value="{{ $idnType->id }}">{{ $idnType->name }}</option>
                                    @endforeach
                                </select>
                                @error('form.identification_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Logo -->
                            <div class="form-group col-md-6">
                                <label>Logo</label>
                                <input type="file" class="form-control" wire:model="form.logo">
                                @error('form.logo')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @if ($form['logo'])
                                    <div class="mt-2">
                                        <img src="{{ $form['logo']->temporaryUrl() }}" alt="Logo"
                                            class="img-thumbnail" width="100">
                                    </div>
                                @endif
                            </div>

                            <!-- Base de datos -->
                           {{--  <div class="form-group col-md-6">
                                <label>Base de Datos</label>
                                <select class="form-control" wire:model.defer="form.database_id">
                                    <option value="">Seleccione una base de datos</option>
                                    @foreach ($databases as $db)
                                        <option value="{{ $db->id }}">{{ $db->name }}</option>
                                    @endforeach
                                </select>
                                @error('form.database_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div> --}}
                        </div>

                        <!-- Botón Guardar -->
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
