
import { modalPartCreate } from "../boat/part/modal-create";
import { modalMaintenanceCreate } from "../boat/maintenance-record/modal-create";
import { modalMachineCreate } from "../boat/machine/modal-create";



document.addEventListener('alpine:init', () => {
    Alpine.data('modalPartCreate', modalPartCreate)
    Alpine.data('modalMachineCreate', modalMachineCreate)
    Alpine.data('modalMaintenanceCreate', modalMaintenanceCreate)

})



window.FacturaCreate = function () {
    var self = null;
}