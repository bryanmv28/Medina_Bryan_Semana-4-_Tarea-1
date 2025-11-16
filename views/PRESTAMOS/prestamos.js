function init() {
    $("#form_prestamos").on("submit", (e) => {
        guardarPrestamo(e);
    });

    $("#form_devolucion").on("submit", (e) => {
        registrarDevolucion(e);
    });

    // Establecer fecha actual por defecto
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById("fecha_prestamo").value = hoy;
    document.getElementById("fecha_devolucion").value = hoy;
}

const ruta = "../../controllers/prestamos.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (prestamos) => {
        prestamos = JSON.parse(prestamos);
        $.each(prestamos, (index, prestamo) => {
            const estadoBadge = prestamo.estado === 'prestado' 
                ? '<span class="badge bg-warning">Prestado</span>' 
                : '<span class="badge bg-success">Devuelto</span>';
            
            const fechaDevolucion = prestamo.fecha_devolucion || 'Pendiente';
            
            const acciones = prestamo.estado === 'prestado'
                ? `<button class='btn btn-sm btn-success' data-bs-toggle="modal" data-bs-target="#ModalDevolucion" onclick='abrirDevolucion(${prestamo.id})'>
                        <i class='bx bx-check'></i> Devolver
                   </button>
                   <button class='btn btn-sm btn-danger' onclick='eliminar(${prestamo.id})'>
                        <i class='bx bx-trash'></i>
                   </button>`
                : `<button class='btn btn-sm btn-danger' onclick='eliminar(${prestamo.id})'>
                        <i class='bx bx-trash'></i>
                   </button>`;

            html += `<tr>
                <td>${index + 1}</td>
                <td>${prestamo.libro}</td>
                <td>${prestamo.nombre_usuario}</td>
                <td>${prestamo.fecha_prestamo}</td>
                <td>${fechaDevolucion}</td>
                <td>${estadoBadge}</td>
                <td>${acciones}</td>
            </tr>`;
        });
        $("#ListaPrestamos").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaPrestamos')) {
            $('#tablaPrestamos').DataTable().destroy();
        }
        
        $('#tablaPrestamos').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            },
            order: [[3, 'desc']] // Ordenar por fecha de préstamo descendente
        });
    });
};

var cargarLibros = () => {
    $.get("../../controllers/libros.controllers.php?op=todos", (libros) => {
        libros = JSON.parse(libros);
        var htmlLibros = '<option value="">Seleccione un libro</option>';
        $.each(libros, (index, libro) => {
            if (libro.cantidad_disponible > 0) {
                htmlLibros += `<option value="${libro.id}">${libro.titulo} (Disponibles: ${libro.cantidad_disponible})</option>`;
            }
        });
        $("#id_libro").html(htmlLibros);
    });
};

var guardarPrestamo = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_prestamos")[0]);
    var accion = ruta + "insertar";

    $.ajax({
        url: accion,
        type: "post",
        data: formData,
        processData: false,
        contentType: false,
        cache: false,
        success: (respuesta) => {
            respuesta = JSON.parse(respuesta);
            if (respuesta == "ok") {
                Swal.fire({
                    icon: 'success',
                    title: 'Éxito',
                    text: 'Préstamo registrado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo registrar el préstamo: ' + respuesta
                });
            }
        }
    });
};

var abrirDevolucion = (id) => {
    document.getElementById("id_devolucion").value = id;
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById("fecha_devolucion").value = hoy;
};

var registrarDevolucion = (e) => {
    e.preventDefault();
    var id = document.getElementById("id_devolucion").value;
    var fecha_devolucion = document.getElementById("fecha_devolucion").value;

    $.post(ruta + "devolver", { 
        id: id, 
        fecha_devolucion: fecha_devolucion 
    }, (respuesta) => {
        respuesta = JSON.parse(respuesta);
        if (respuesta == "ok") {
            Swal.fire({
                icon: 'success',
                title: 'Éxito',
                text: 'Devolución registrada correctamente',
                timer: 2000
            });
            cargarLista();
            $("#ModalDevolucion").modal("hide");
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo registrar la devolución: ' + respuesta
            });
        }
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el registro del préstamo",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post(ruta + "eliminar", { id: id }, (respuesta) => {
                respuesta = JSON.parse(respuesta);
                if (respuesta == "ok") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'Préstamo eliminado correctamente',
                        timer: 2000
                    });
                    cargarLista();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo eliminar: ' + respuesta
                    });
                }
            });
        }
    });
};

var limpiarModal = () => {
    document.getElementById("id").value = "";
    document.getElementById("id_libro").value = "";
    document.getElementById("nombre_usuario").value = "";
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById("fecha_prestamo").value = hoy;
    $("#ModalPrestamo").modal("hide");
};

init();