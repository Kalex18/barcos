
import { modalPartCreate } from "../boat/part/modal-create";
import { modalMaintenanceCreate } from "../boat/maintenance-record/modal-create";




document.addEventListener('alpine:init', () => {
    Alpine.data('modalPartCreate', modalPartCreate)
    Alpine.data('modalMaintenanceCreate', modalMaintenanceCreate)

})

window.addEventListener('open-ModalPartCategory', function (event) {
    $('#ModalPartCategory').modal('show');
});



window.addEventListener('close-ModalPartCategory', function (event) {
    $('#ModalPartCategory').modal('hide');
});

