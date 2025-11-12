<div>
    <div class="modal fade" id="ModalMaintenance" tabindex="-1" aria-labelledby="ModalMaintenance" 
        wire:ignore.self>
        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-height: 80vh;" x-data="modalMaintenanceCreate">
            <form class="modal-content" wire:submit.prevent="Store">

                <div class="modal-header">
                    <h5 class="modal-title" id="ModalMaintenanceyLabel">Mantenimiento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body row g-3">


                     <div class="col-md-6" wire:ignore>
                        <label class="form-label">Pieza</label>
                        <select x-ref="selectize_part"></select>
                        @error('form.part_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Fecha</label>
                        <input type="date" class="form-control" wire:model.defer="form.date">
                        @error('form.date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción</label>
                        <input type="text" class="form-control" placeholder="Ingrese una descripción"
                            wire:model.defer="form.description">
                        @error('form.description')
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
