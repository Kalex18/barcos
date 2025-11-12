import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // JS

                'resources/assets/js/address-editable.js',

                'resources/assets/js/address-editable.js',
                'resources/assets/js/apexcharts.js',
                'resources/assets/js/reply.js',
                'resources/assets/js/blog-edit.js',
                'resources/assets/js/bootstrap-editable.js',
                'resources/assets/js/calendar.js',
                'resources/assets/js/carousel.js',
                'resources/assets/js/chart.js',
                'resources/assets/js/chat.js',
                'resources/assets/js/checkout.js',
                'resources/assets/js/client-create.js',
                'resources/assets/js/colorpicker.js',
                'resources/assets/js/custom.js',
                'resources/assets/js/custom1.js',
                'resources/assets/js/echarts.js',
                'resources/assets/js/flot.js',
                'resources/assets/js/form-editor2.js',
                'resources/assets/js/formelementadvnced.js',
                'resources/assets/js/form-elements.js',
                'resources/assets/js/form-layouts.js',
                'resources/assets/js/form-validation.js',
                'resources/assets/js/form-wizard.js',
                'resources/assets/js/fullcalendar.js',
                'resources/assets/js/index1.js',
                'resources/assets/js/index.js',
                'resources/assets/js/invoice-create.js',
                'resources/assets/js/invoice-edit.js',
                'resources/assets/js/invoice-timelog.js',
                'resources/assets/js/jvectormap.js',
                'resources/assets/js/mail-settings.js',
                'resources/assets/js/map-leafleft.js',
                'resources/assets/js/mapelmaps.js',
                'resources/assets/js/morris.js',
                'resources/assets/js/nvd3.js',
                'resources/assets/js/products.js',
                'resources/assets/js/profile.js',
                'resources/assets/js/progress.js',
                'resources/assets/js/project-details.js',
                'resources/assets/js/project-list.js',
                'resources/assets/js/projects-edit.js',
                'resources/assets/js/projects-new.js',
                'resources/assets/js/projects.js',
                'resources/assets/js/rangeslider.js',
                'resources/assets/js/select2.js',
                'resources/assets/js/sticky.js',
                'resources/assets/js/summernote.js',
                'resources/assets/js/table-data.js',
                'resources/assets/js/table-editable.js',
                'resources/assets/js/task-create.js',
                'resources/assets/js/task-edit.js',
                'resources/assets/js/tasks-list.js',
                'resources/assets/js/themeColors.js',
                'resources/assets/js/ticket-details.js',
                'resources/assets/js/timline.js',
                'resources/assets/js/tooltip&popover.js',
                'resources/assets/js/TypeHead.js',
                'resources/assets/js/userlist.js',

                // CSS
                'resources/assets/css/animated.css',
                'resources/js/app.js'
       
            ],
            refresh: true, // HMR en Blade
        }),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources'),
        },
    },
    build: {
        outDir: 'public/assets', // carpeta de salida
        rollupOptions: {
            input: [
                // Directorios copiados (opcional: se puede manejar con Vite Copy Plugin)
                'resources/assets/images',
                'resources/assets/plugins',
                'resources/assets/switcher'
            ]
        }
    }
});
