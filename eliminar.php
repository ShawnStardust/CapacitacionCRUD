<?php
include "modelo/conexion.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "DELETE FROM Colaboradores WHERE id = $id";
    if ($conn->query($sql) === TRUE) {

        header("Location: index.php");
        exit;
    } else {
        echo "Error al eliminar: " . $conn->error;
    }
} else {
    echo "ID no válido.";
}
