<?php
error_reporting(E_ALL);
require_once('../config/sesiones.php');
require_once("../models/roles.models.php");

$Roles = new Roles;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Roles->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
        
    case 'uno':
        $id = $_POST["id"];
        $datos = array();
        $datos = $Roles->uno($id);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
}