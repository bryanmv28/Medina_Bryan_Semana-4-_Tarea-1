<?php
require_once('../config/conexion.php');

class Prestamos
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT p.*, l.titulo as libro 
                   FROM prestamos p
                   INNER JOIN libros l ON p.id_libro = l.id
                   ORDER BY p.fecha_prestamo DESC";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM prestamos WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function insertar($id_libro, $nombre_usuario, $fecha_prestamo)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id_libro = mysqli_real_escape_string($con, $id_libro);
        $nombre_usuario = mysqli_real_escape_string($con, $nombre_usuario);
        $fecha_prestamo = mysqli_real_escape_string($con, $fecha_prestamo);
        
        $cadena = "INSERT INTO prestamos(id_libro, nombre_usuario, fecha_prestamo, estado) 
                   VALUES ($id_libro, '$nombre_usuario', '$fecha_prestamo', 'prestado')";
        
        if (mysqli_query($con, $cadena)) {
            // Reducir cantidad disponible del libro
            $updateLibro = "UPDATE libros SET cantidad_disponible = cantidad_disponible - 1 WHERE id = $id_libro";
            mysqli_query($con, $updateLibro);
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function devolver($id, $fecha_devolucion)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $fecha_devolucion = mysqli_real_escape_string($con, $fecha_devolucion);
        
        // Obtener el id del libro
        $getLibro = "SELECT id_libro FROM prestamos WHERE id = $id";
        $resultado = mysqli_query($con, $getLibro);
        $libro = mysqli_fetch_assoc($resultado);
        
        $cadena = "UPDATE prestamos SET 
                   fecha_devolucion='$fecha_devolucion', 
                   estado='devuelto' 
                   WHERE id=$id";
        
        if (mysqli_query($con, $cadena)) {
            // Aumentar cantidad disponible del libro
            $updateLibro = "UPDATE libros SET cantidad_disponible = cantidad_disponible + 1 WHERE id = " . $libro['id_libro'];
            mysqli_query($con, $updateLibro);
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function eliminar($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "DELETE FROM prestamos WHERE id = $id";
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }
}