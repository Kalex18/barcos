import { modalPartCreate } from "../boat/part/modal-create";


document.addEventListener('alpine:init', () => {
    Alpine.data('modalPartCreate', modalPartCreate)
})

window.addEventListener('open-ModalPartCategory', function (event) {
    $('#ModalPartCategory').modal('show');
});



window.addEventListener('close-ModalPartCategory', function (event) {
    $('#ModalPartCategory').modal('hide');
});

window.addEventListener('open-ModalMaintenance', function (event) {
    $('#ModalMaintenance').modal('show');
});

window.addEventListener('close-ModalMaintenance', function (event) {
    $('#ModalMaintenance').modal('hide');
});