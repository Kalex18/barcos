export function modalPartCreate() {
    var self = null;

    return {
        'form': this.$wire.entangle('form'),
        'extra_fields': this.$wire.entangle('form.extra_fields'),


        init() {
            self = this;
            window.addEventListener('open-ModalPart', function (event) {
                $('#ModalPart').modal('show');
            });
            window.addEventListener('close-ModalPart', function (event) {
                $('#ModalPart').modal('hide');
            });
        }, removeField(i) {
            this.extra_fields.splice(i, 1);

        }, addField() {
            this.extra_fields.push({ clave: '', valor: '' });
        }, getJson() {
            let obj = {};
            this.extra_fields.forEach(c => {
                if (c.clave.trim() !== '') obj[c.clave] = c.valor;
            });
            return obj;
        }
    };
}