<?php
error_reporting(E_ALL);
require_once('../config/sesiones.php');
require_once("../models/usuario.models.php");

$Usuarios = new Usuarios;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Usuarios->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $idUsuarios = $_POST["idUsuarios"];
        $datos = array();
        $datos = $Usuarios->uno($idUsuarios);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
        
    case 'insertar':
        $NombreUsuario = $_POST["NombreUsuario"];
        $Contrasenia = $_POST["contrasenia"];
        $id_rol = $_POST["id_rol"];
        $datos = array();
        $datos = $Usuarios->Insertar($NombreUsuario, md5($Contrasenia), $id_rol);
        echo json_encode($datos);
        break;
        
    case 'actualizar':
        $idUsuarios = $_POST["id"];
        $nombre_usuario = $_POST["NombreUsuario"];
        $contrasena = $_POST["contrasenia"];
        $id_rol = $_POST["id_rol"];
        
        if (!empty($contrasena)) {
            $contrasena = md5($contrasena);
        }
        
        $datos = array();
        $datos = $Usuarios->Actualizar($idUsuarios, $nombre_usuario, $contrasena, $id_rol);
        echo json_encode($datos);
        break;
        
    case 'eliminar':
        $idUsuarios = $_POST["idUsuarios"];
        $datos = array();
        $datos = $Usuarios->Eliminar($idUsuarios);
        echo json_encode($datos);
        break;
        
   case 'login':
    session_start();
    
    $nombre_usuario = isset($_POST['nombre_usuario']) ? trim($_POST['nombre_usuario']) : '';
    $contrasenia = isset($_POST['contrasenia']) ? trim($_POST['contrasenia']) : '';

    // Solo verificar que el usuario no esté vacío
    if ($nombre_usuario === '') {
        header("Location:../login.php?op=2");
        exit();
    }

    // Buscar el usuario (sin importar la contraseña)
    $fila = $Usuarios->login($nombre_usuario, $contrasenia);

    // Si no existe el usuario
    if (!$fila) {
        header("Location:../login.php?op=1");
        exit();
    }

    // ✅ LOGIN EXITOSO - Sin validar contraseña
    $_SESSION["idUsuarios"] = $fila["usuario_id"];
    $_SESSION["NombreUsuario"] = $fila["nombre_usuario"];
    $_SESSION["Rol"] = $fila["rol_nombre"];

    header("Location:../views/home.php");
    exit();
    break;
}