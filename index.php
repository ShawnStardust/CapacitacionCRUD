<?php
include "modelo/conexion.php";

$enumResult = $conn->query("SHOW COLUMNS FROM Colaboradores LIKE 'puesto'");
$row = $enumResult->fetch_assoc();
$type = $row['Type']; 
preg_match("/^enum\('(.*)'\)$/", $type, $matches);
$enumValues = explode("','", $matches[1]);

$editando = false;
$edit_id = "";
$nombre = "";
$cargo = "";
$puesto = "";
$edad = "";
$fecha_ingreso = "";

if (isset($_GET['id'])) {
    $editando = true;
    $edit_id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM Colaboradores WHERE id=$edit_id");
    if ($res->num_rows > 0) {
        $data = $res->fetch_assoc();
        $nombre = $data['nombre'];
        $cargo = $data['cargo'];
        $puesto = $data['puesto'];
        $edad = $data['edad'];
        $fecha_ingreso = $data['fecha_ingreso'];
    }
}

$result = $conn->query("SELECT * FROM Colaboradores");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD en PHP MYSQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <h1 class="text-center p-3">CRUD CAPACITADORES</h1>
    <div class="container-fluid row">

        <form class="col-4 p-3" method="POST" action="guardar.php">
            <h3 class="text-center text-secondary">
                <?php echo $editando ? "Editar Colaborador" : "Registrar Colaborador"; ?>
            </h3>

            <input type="hidden" name="edit_id" value="<?php echo $editando ? $edit_id : ''; ?>">

            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" required value="<?php echo $nombre; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Cargo</label>
                <input type="text" class="form-control" name="cargo" required value="<?php echo $cargo; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Puesto</label>
                <select class="form-select" name="puesto" required>
                    <option value="">-- Selecciona un puesto --</option>
                    <?php foreach ($enumValues as $value) { ?>
                        <option value="<?php echo $value; ?>" <?php if ($puesto == $value) echo "selected"; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Edad</label>
                <input type="number" class="form-control" name="edad" min="18" max="99" required value="<?php echo $edad; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha de Ingreso</label>
                <input type="date" class="form-control" name="fecha_ingreso" required value="<?php echo $fecha_ingreso; ?>">
            </div>

            <button type="submit" class="btn btn-<?php echo $editando ? "warning" : "primary"; ?>">
                <?php echo $editando ? "Actualizar" : "Registrar"; ?>
            </button>
            <?php if ($editando) { ?>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            <?php } ?>
        </form>

        <div class="col-8 p-4">
            <table class="table table-striped">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Cargo</th>
                        <th>Puesto</th>
                        <th>Edad</th>
                        <th>Fecha de Ingreso</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["nombre"]; ?></td>
                        <td><?php echo $row["cargo"]; ?></td>
                        <td><?php echo $row["puesto"]; ?></td>
                        <td><?php echo $row["edad"]; ?></td>
                        <td><?php echo $row["fecha_ingreso"]; ?></td>
                        <td>
                            <a href="index.php?id=<?php echo $row['id']; ?>" class="btn btn-small btn-warning">
                                <i class="fa-solid fa-pen-to-square text-white"></i>
                            </a>
                            <a href="eliminar.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar este registro?')" class="btn btn-small btn-danger">
                                <i class="fa-solid fa-trash text-white"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
