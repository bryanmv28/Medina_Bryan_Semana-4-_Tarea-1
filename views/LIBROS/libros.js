function init() {
    $("#form_libros").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/libros.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (libros) => {
        libros = JSON.parse(libros);
        $.each(libros, (index, libro) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${libro.titulo}</td>
                <td>${libro.autor}</td>
                <td>${libro.isbn || 'N/A'}</td>
                <td>${libro.año_publicacion || 'N/A'}</td>
                <td><span class="badge bg-info">${libro.categoria || 'Sin categoría'}</span></td>
                <td><span class="badge bg-${libro.cantidad_disponible > 0 ? 'success' : 'danger'}">${libro.cantidad_disponible}</span></td>
                <td>
                    <button class='btn btn-sm btn-primary' data-bs-toggle="modal" data-bs-target="#ModalLibro" onclick='uno(${libro.id})'>
                        <i class='bx bx-edit'></i>
                    </button>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${libro.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaLibros").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaLibros')) {
            $('#tablaLibros').DataTable().destroy();
        }
        
        $('#tablaLibros').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var cargarAutores = () => {
    $.get("../../controllers/autores.controllers.php?op=todos", (autores) => {
        autores = JSON.parse(autores);
        var htmlAutores = '<option value="">Seleccione un autor</option>';
        $.each(autores, (index, autor) => {
            htmlAutores += `<option value="${autor.id}">${autor.nombre} ${autor.apellido}</option>`;
        });
        $("#id_autor").html(htmlAutores);
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_libros")[0]);
    var accion = "";
    var id = document.getElementById("id").value;

    if (parseInt(id) > 0) {
        accion = ruta + "actualizar";
    } else {
        accion = ruta + "insertar";
    }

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
                    text: 'Libro guardado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar el libro: ' + respuesta
                });
            }
        }
    });
};

var uno = async (id) => {
    await cargarAutores();
    $.post(ruta + "uno", { id: id }, (libro) => {
        libro = JSON.parse(libro);
        document.getElementById("id").value = libro.id;
        document.getElementById("titulo").value = libro.titulo;
        document.getElementById("id_autor").value = libro.id_autor;
        document.getElementById("isbn").value = libro.isbn;
        document.getElementById("año_publicacion").value = libro.año_publicacion;
        document.getElementById("categoria").value = libro.categoria;
        document.getElementById("cantidad_disponible").value = libro.cantidad_disponible;
        document.getElementById("tituloModal").textContent = "Editar Libro";
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el libro y todos sus préstamos",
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
                        text: 'Libro eliminado correctamente',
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
    document.getElementById("titulo").value = "";
    document.getElementById("id_autor").value = "";
    document.getElementById("isbn").value = "";
    document.getElementById("año_publicacion").value = "";
    document.getElementById("categoria").value = "";
    document.getElementById("cantidad_disponible").value = "1";
    document.getElementById("tituloModal").textContent = "Nuevo Libro";
    $("#ModalLibro").modal("hide");
};

init();