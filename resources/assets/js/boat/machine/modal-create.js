export function modalMachineCreate() {
    var self = null;

    return {
        'form': this.$wire.entangle('form'),
        'extra_fields': this.$wire.entangle('form.extra_fields'),
        'departaments': this.$wire.entangle('departaments'),



        init() {
            self = this;





            window.addEventListener('open-ModalPartCategory', async function (event) {
                await self.$nextTick(); // Espera a que Alpine sincronice el estado
                $(self.$refs.selectize_departament).selectize({
                    valueField: 'id',
                    labelField: 'name',
                    placeholder: 'Departamento',
                    searchField: ['code', 'name'],
                    options: self.departaments,
                    render: {
                        item: function (item, escape) {
                            return self.selectizeOption(item);
                        },
                        option: function (item, escape) {
                            return self.selectizeOption(item);
                        }

                    },
                    onInitialize: function () {
                        if (self.form.departament_id) {
                            this.setValue(self.form.departament_id);
                        }
                    },
                    onChange: function (value) {
                        let parsed = parseInt(value);
                        self.form.departament_id = isNaN(parsed) ? null : parsed;

                    }
                });

                $('#ModalPartCategory').modal('show');


            });

            window.addEventListener('close-ModalPartCategory', function (event) {
                $('#ModalPartCategory').modal('hide');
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
        },
        selectizeOption(item) {
            return `
        <div >
            <div style="font-weight: 700; color: #333;">
                <i class="fa fa-cube text-primary mr-1"></i> ${item.name}
            </div> </div>
    `;
        }
    };
}