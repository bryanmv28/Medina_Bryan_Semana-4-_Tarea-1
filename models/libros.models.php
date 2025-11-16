<?php
require_once('../config/conexion.php');

class Libros
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT l.*, CONCAT(a.nombre, ' ', a.apellido) as autor 
                   FROM libros l
                   INNER JOIN autores a ON l.id_autor = a.id
                   ORDER BY l.titulo";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM libros WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function insertar($titulo, $id_autor, $isbn, $año_publicacion, $categoria, $cantidad_disponible)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $titulo = mysqli_real_escape_string($con, $titulo);
        $id_autor = mysqli_real_escape_string($con, $id_autor);
        $isbn = mysqli_real_escape_string($con, $isbn);
        $año_publicacion = mysqli_real_escape_string($con, $año_publicacion);
        $categoria = mysqli_real_escape_string($con, $categoria);
        $cantidad_disponible = mysqli_real_escape_string($con, $cantidad_disponible);
        
        $cadena = "INSERT INTO libros(titulo, id_autor, isbn, año_publicacion, categoria, cantidad_disponible) 
                   VALUES ('$titulo', $id_autor, '$isbn', $año_publicacion, '$categoria', $cantidad_disponible)";
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function actualizar($id, $titulo, $id_autor, $isbn, $año_publicacion, $categoria, $cantidad_disponible)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $titulo = mysqli_real_escape_string($con, $titulo);
        $id_autor = mysqli_real_escape_string($con, $id_autor);
        $isbn = mysqli_real_escape_string($con, $isbn);
        $año_publicacion = mysqli_real_escape_string($con, $año_publicacion);
        $categoria = mysqli_real_escape_string($con, $categoria);
        $cantidad_disponible = mysqli_real_escape_string($con, $cantidad_disponible);
        
        $cadena = "UPDATE libros SET 
                   titulo='$titulo', 
                   id_autor=$id_autor, 
                   isbn='$isbn', 
                   año_publicacion=$año_publicacion, 
                   categoria='$categoria', 
                   cantidad_disponible=$cantidad_disponible 
                   WHERE id=$id";
        
        if (mysqli_query($con, $cadena)) {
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
        $cadena = "DELETE FROM libros WHERE id = $id";
        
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