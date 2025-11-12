import selectize from "@selectize/selectize";

export function modalMaintenanceCreate() {
    var self = null;

    return {
        'form': this.$wire.entangle('form'),
        'extra_data': this.$wire.entangle('form.extra_data'),
        'parts': this.$wire.entangle('parts'),
        init() {
            self = this;


            window.addEventListener('open-ModalMaintenance', async function (event) {
                await self.$nextTick(); // Espera a que Alpine sincronice el estado
                $(self.$refs.selectize_part).selectize({
                    valueField: 'id',
                    labelField: 'name',
                    placeholder: 'Pieza',
                    searchField: ['serial', 'name', 'identificacion'],
                    options: self.parts,
                    render: {
                        item: function (item, escape) {
                            return self.selectizeOption(item);
                        },
                        option: function (item, escape) {
                            return self.selectizeOption(item);
                        }

                    },
                    onInitialize: function () {
                        if (self.form.part_id) {
                            this.setValue(self.form.part_id);
                        }
                    },
                    onChange: function (value) {
                        let parsed = parseInt(value);
                        self.form.part_id = isNaN(parsed) ? null : parsed;

                    }
                });

                $('#ModalMaintenance').modal('show');


            });

            window.addEventListener('close-ModalMaintenance', function (event) {
                $('#ModalMaintenance').modal('hide');
            });
        }, selectizeOption(item) {
            let html = `
        <div style="
            padding: 6px 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            flex-direction: column;
            font-size: 13px;
            line-height: 1.4;
        ">
            <div style="font-weight: 700; color: #333;">
                <i class="fa fa-cube text-primary mr-1"></i> ${item.name}
            </div>
    `;

            if (item.category) {
                html += `
            <div style="color: #666;">
                <strong>Categoría:</strong> ${item.category.name}
            </div>
        `;
            }

            if (item.serial) {
                html += `
            <div style="color: #666;">
                <strong>Serial:</strong> ${item.serial}
            </div>
        `;
            }

            if (item.type) {
                html += `
            <div style="color: #666;">
                <strong>Tipo:</strong> ${item.type}
            </div>
        `;
            }

            if (item.model) {
                html += `
            <div style="color: #666;">
                <strong>Modelo:</strong> ${item.model}
            </div>
        `;
            }

            html += '</div>';
            return html;
        }
    };
}