<?php
error_reporting(E_ALL);
require_once("../models/prestamos.models.php");

$Prestamos = new Prestamos;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Prestamos->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Prestamos->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $id_libro = $_POST["id_libro"];
        $nombre_usuario = $_POST["nombre_usuario"];
        $fecha_prestamo = $_POST["fecha_prestamo"];
        $datos = array();
        $datos = $Prestamos->insertar($id_libro, $nombre_usuario, $fecha_prestamo);
        echo json_encode($datos);
        break;
        
    case 'devolver':
        $id = $_POST["id"];
        $fecha_devolucion = $_POST["fecha_devolucion"];
        $datos = array();
        $datos = $Prestamos->devolver($id, $fecha_devolucion);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Prestamos->eliminar($id);
        echo json_encode($datos);
        break;
}