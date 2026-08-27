// Bootstrap
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// AdminLTE
import 'admin-lte/dist/css/adminlte.min.css';
import 'admin-lte/dist/js/adminlte.min.js';

// Font Awesome
import '@fortawesome/fontawesome-free/css/all.min.css';

// DataTables
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';
import DataTable from 'datatables.net-bs5';

// Chart.js
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);

// jQuery (required by AdminLTE)
import $ from 'jquery';
window.$ = window.jQuery = $;

// DataTables on all tables with .datatable class
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table.datatable').forEach(function (table) {
        new DataTable(table, {
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
            },
            responsive: true,
        });
    });
});

// Make Chart.js globally accessible for inline blade scripts
window.Chart = Chart;
