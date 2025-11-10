<div>
    <div class="row row-sm">
        <div class="col-lg-12 col-xl-12 col-md-12 col-sm-12">
            <div class="card box-shadow-0">

                <div class="card-body">
                    <form wire:submit.prevent="store">

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>Nombre </label>
                                <input type="text" class="form-control" placeholder="Ingrese nombre completo"
                                    wire:model.defer="form.name">
                                @error('form.name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Matricula</label>
                                <input type="text" class="form-control"
                                    placeholder="Ingrese número de placa o matricula"
                                    wire:model.defer="form.number_plate">
                                @error('form.number_plate')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label>Descripcion</label>
                                <input type="text" class="form-control" placeholder="Ingrese una descripcion"
                                    wire:model.defer="form.description">
                                @error('form.description')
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
