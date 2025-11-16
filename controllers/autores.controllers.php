<?php
error_reporting(E_ALL);
require_once("../models/autores.models.php");

$Autores = new Autores;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Autores->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Autores->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $nacionalidad = $_POST["nacionalidad"];
        $fecha_nacimiento = $_POST["fecha_nacimiento"];
        $datos = array();
        $datos = $Autores->insertar($nombre, $apellido, $nacionalidad, $fecha_nacimiento);
        echo json_encode($datos);
        break;
        
    case 'actualizar':
        $id = $_POST["id"];
        $nombre = $_POST["nombre"];
        $apellido = $_POST["apellido"];
        $nacionalidad = $_POST["nacionalidad"];
        $fecha_nacimiento = $_POST["fecha_nacimiento"];
        $datos = array();
        $datos = $Autores->actualizar($id, $nombre, $apellido, $nacionalidad, $fecha_nacimiento);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Autores->eliminar($id);
        echo json_encode($datos);
        break;
}