<?php
error_reporting(E_ALL);
require_once("../models/libros.models.php");

$Libros = new Libros;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Libros->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Libros->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $titulo = $_POST["titulo"];
        $id_autor = $_POST["id_autor"];
        $isbn = $_POST["isbn"];
        $año_publicacion = $_POST["año_publicacion"];
        $categoria = $_POST["categoria"];
        $cantidad_disponible = $_POST["cantidad_disponible"];
        $datos = array();
        $datos = $Libros->insertar($titulo, $id_autor, $isbn, $año_publicacion, $categoria, $cantidad_disponible);
        echo json_encode($datos);
        break;
        
    case 'actualizar':
        $id = $_POST["id"];
        $titulo = $_POST["titulo"];
        $id_autor = $_POST["id_autor"];
        $isbn = $_POST["isbn"];
        $año_publicacion = $_POST["año_publicacion"];
        $categoria = $_POST["categoria"];
        $cantidad_disponible = $_POST["cantidad_disponible"];
        $datos = array();
        $datos = $Libros->actualizar($id, $titulo, $id_autor, $isbn, $año_publicacion, $categoria, $cantidad_disponible);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Libros->eliminar($id);
        echo json_encode($datos);
        break;
}