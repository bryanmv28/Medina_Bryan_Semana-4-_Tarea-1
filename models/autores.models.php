<?php
require_once('../config/conexion.php');

class Autores
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM autores ORDER BY apellido, nombre";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function uno($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $cadena = "SELECT * FROM autores WHERE id = $id";
        $datos = mysqli_query($con, $cadena);
        $con->close();
        return $datos;
    }

    public function insertar($nombre, $apellido, $nacionalidad, $fecha_nacimiento)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombre = mysqli_real_escape_string($con, $nombre);
        $apellido = mysqli_real_escape_string($con, $apellido);
        $nacionalidad = mysqli_real_escape_string($con, $nacionalidad);
        $fecha_nacimiento = mysqli_real_escape_string($con, $fecha_nacimiento);
        
        $cadena = "INSERT INTO autores(nombre, apellido, nacionalidad, fecha_nacimiento) 
                   VALUES ('$nombre','$apellido','$nacionalidad','$fecha_nacimiento')";
        
        if (mysqli_query($con, $cadena)) {
            $con->close();
            return 'ok';
        } else {
            $error = mysqli_error($con);
            $con->close();
            return 'Error: ' . $error;
        }
    }

    public function actualizar($id, $nombre, $apellido, $nacionalidad, $fecha_nacimiento)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = mysqli_real_escape_string($con, $id);
        $nombre = mysqli_real_escape_string($con, $nombre);
        $apellido = mysqli_real_escape_string($con, $apellido);
        $nacionalidad = mysqli_real_escape_string($con, $nacionalidad);
        $fecha_nacimiento = mysqli_real_escape_string($con, $fecha_nacimiento);
        
        $cadena = "UPDATE autores SET 
                   nombre='$nombre', 
                   apellido='$apellido', 
                   nacionalidad='$nacionalidad', 
                   fecha_nacimiento='$fecha_nacimiento' 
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
        $cadena = "DELETE FROM autores WHERE id = $id";
        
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