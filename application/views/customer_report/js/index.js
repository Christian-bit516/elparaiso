$(document).ready(function() {
    console.log('Inicializando reporte de clientes...');
    listar();
});

function listar() {
    console.log('Iniciando listado...');
    destroy_datatable();

    $("#tbllistado").DataTable({
        // Clases de Bootstrap 5 para alinear los botones y el buscador
        dom: '<"d-flex justify-content-between align-items-center flex-wrap mb-1"Bf>rt<"d-flex justify-content-between align-items-center mt-1"ip>',
        buttons: [
            {
                extend: 'copy',
                text: '<i class="fas fa-copy"></i> Copiar',
                className: 'btn btn-primary btn-sm'
            },
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger btn-sm'
            }
        ],
        "ajax": {
            "url": BASE_URL + "Customer_Report/get_report_data",
            "type": "GET",
            "data": function(d) {
                const filters = {
                    document_number: $("#document_number").val(),
                    name: $("#name").val(),
                    status: $("#status").val()
                };
                console.log('Enviando filtros:', filters);
                return filters;
            },
            "dataSrc": function(json) {
                console.log('Respuesta del servidor:', json);
                if (json.status === "OK") {
                    if (json.data && json.data.length > 0) {
                        return json.data;
                    } else {
                        functions.toast_message('warning', 'No se encontraron registros', 'Información');
                        return [];
                    }
                } else {
                    functions.toast_message(json.type, json.msg, 'Error');
                    return [];
                }
            }
        },
        "columns": [
            { "data": "name" },
            { "data": "document_type" },
            { "data": "document_number" },
            { "data": "phone" },
            { "data": "email" },
            { "data": "address" },
            { 
                "data": "status",
                "className": "text-center",
                "render": function(data) {
                    if (data == 1) {
                        return '<span class="badge bg-success">Activo</span>';
                    } else {
                        return '<span class="badge bg-danger">Inactivo</span>';
                    }
                }
            }
        ],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        // ¡LA SOLUCIÓN ESTÁ AQUÍ!
        "responsive": false, // Evita que DataTables oculte las columnas
        "scrollX": true,     // Fuerza la aparición de la barra de desplazamiento horizontal
        "pageLength": 25,
        "order": [[0, "asc"]],
        "processing": true,
        "serverSide": false
    });
}

function destroy_datatable() {
    if ($.fn.DataTable.isDataTable("#tbllistado")) {
        $("#tbllistado").DataTable().destroy();
    }
}

function resetear() {
    $("#document_number").val("");
    $("#name").val("");
    $("#status").val("");
    listar();
}