<?php
include "modelo/conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $cargo = $_POST["cargo"];
    $puesto = $_POST["puesto"];
    $edad = $_POST["edad"];
    $fecha_ingreso = $_POST["fecha_ingreso"];

    if (isset($_POST["edit_id"]) && $_POST["edit_id"] != "") {

        $id = intval($_POST["edit_id"]);
        $sql = "UPDATE Colaboradores 
                SET nombre='$nombre', cargo='$cargo', puesto='$puesto', edad=$edad, fecha_ingreso='$fecha_ingreso'
                WHERE id=$id";
    } else {

        $sql = "INSERT INTO Colaboradores (nombre, cargo, puesto, edad, fecha_ingreso) 
                VALUES ('$nombre', '$cargo', '$puesto', $edad, '$fecha_ingreso')";
    }

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
