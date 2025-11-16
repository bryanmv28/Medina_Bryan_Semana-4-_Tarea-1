function init() {
    $("#form_autores").on("submit", (e) => {
        guardarEditar(e);
    });
}

const ruta = "../../controllers/autores.controllers.php?op=";

$().ready(() => {
    cargarLista();
});

var cargarLista = () => {
    var html = "";
    $.get(ruta + "todos", (autores) => {
        autores = JSON.parse(autores);
        $.each(autores, (index, autor) => {
            html += `<tr>
                <td>${index + 1}</td>
                <td>${autor.nombre}</td>
                <td>${autor.apellido}</td>
                <td>${autor.nacionalidad || 'No especificada'}</td>
                <td>${autor.fecha_nacimiento || 'No registrada'}</td>
                <td>
                    <button class='btn btn-sm btn-primary' data-bs-toggle="modal" data-bs-target="#ModalAutor" onclick='uno(${autor.id})'>
                        <i class='bx bx-edit'></i>
                    </button>
                    <button class='btn btn-sm btn-danger' onclick='eliminar(${autor.id})'>
                        <i class='bx bx-trash'></i>
                    </button>
                </td>
            </tr>`;
        });
        $("#ListaAutores").html(html);
        
        if ($.fn.DataTable.isDataTable('#tablaAutores')) {
            $('#tablaAutores').DataTable().destroy();
        }
        
        $('#tablaAutores').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            }
        });
    });
};

var guardarEditar = (e) => {
    e.preventDefault();
    var formData = new FormData($("#form_autores")[0]);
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
                    text: 'Autor guardado correctamente',
                    timer: 2000
                });
                cargarLista();
                limpiarModal();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo guardar el autor: ' + respuesta
                });
            }
        }
    });
};

var uno = (id) => {
    $.post(ruta + "uno", { id: id }, (autor) => {
        autor = JSON.parse(autor);
        document.getElementById("id").value = autor.id;
        document.getElementById("nombre").value = autor.nombre;
        document.getElementById("apellido").value = autor.apellido;
        document.getElementById("nacionalidad").value = autor.nacionalidad;
        document.getElementById("fecha_nacimiento").value = autor.fecha_nacimiento;
        document.getElementById("tituloModal").textContent = "Editar Autor";
    });
};

var eliminar = (id) => {
    Swal.fire({
        title: '¿Está seguro?',
        text: "Esta acción eliminará el autor",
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
                        text: 'Autor eliminado correctamente',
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
    document.getElementById("nombre").value = "";
    document.getElementById("apellido").value = "";
    document.getElementById("nacionalidad").value = "";
    document.getElementById("fecha_nacimiento").value = "";
    document.getElementById("tituloModal").textContent = "Nuevo Autor";
    $("#ModalAutor").modal("hide");
};

init();