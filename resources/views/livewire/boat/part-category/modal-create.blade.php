<div>
    <div class="modal fade" id="ModalPartCategory" tabindex="-1" aria-labelledby="ModalPartCategoryLabel" aria-hidden="true" wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-height: 80vh;">
            <form class="modal-content" wire:submit.prevent="Store">
                
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalPartCategoryLabel">Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" placeholder="Ingrese nombre completo" wire:model.defer="form.name">
                        @error('form.name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Descripción</label>
                        <input type="text" class="form-control" placeholder="Ingrese una descripción" wire:model.defer="form.description">
                        @error('form.description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="status" wire:model="form.status">
                            <label class="form-check-label" for="status">Activo</label>
                        </div>
                        @error('form.status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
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
