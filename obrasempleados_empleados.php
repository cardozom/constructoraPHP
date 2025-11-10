<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    exit("Sesión no válida");
}

$empresaId = $_SESSION["EmpresaId"];
$obraId = isset($_GET["ObraId"]) ? intval($_GET["ObraId"]) : 0;

if ($obraId <= 0) {
    echo "<p class='text-muted text-center'>Seleccione una obra primero</p>";
    exit();
}

// Obtener empleados asignados a esta obra
$stmt = $pdo->prepare("SELECT EmpleadoId FROM Obras_Empleados WHERE ObraId=?");
$stmt->execute([$obraId]);
$empleadosAsignados = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $empleadosAsignados[] = $row['EmpleadoId'];
}

// Obtener todos los empleados de la empresa
$stmt = $pdo->prepare("SELECT * FROM Empleados WHERE EmpresaId=? AND Habilitado='SI' ORDER BY Empleado");
$stmt->execute([$empresaId]);
$empleados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<table class="table table-bordered table-striped table-sm">
    <thead class="table-dark">
        <tr>
            <th style="width: 50px;">
                <input type="checkbox" id="checkTodos" onchange="seleccionarTodos(this)">
            </th>
            <th>Empleado</th>
            <th>Categoría</th>
            <th>Valor Hora</th>
            <th>Jornal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($empleados)): ?>
        <tr>
            <td colspan="5" class="text-center text-muted">No hay empleados disponibles</td>
        </tr>
        <?php else: ?>
        <?php foreach($empleados as $e): ?>
        <?php $estaAsignado = in_array($e['EmpleadoId'], $empleadosAsignados); ?>
        <tr>
            <td class="text-center">
                <input type="checkbox" 
                       class="empleado-checkbox" 
                       value="<?= $e['EmpleadoId'] ?>" 
                       id="empleado_<?= $e['EmpleadoId'] ?>"
                       <?= $estaAsignado ? 'checked' : '' ?>>
            </td>
            <td><?= htmlspecialchars($e['Empleado']) ?></td>
            <td><?= htmlspecialchars($e['Categoria'] ?? '-') ?></td>
            <td class="text-end"><?= $e['ValorHora'] ? number_format($e['ValorHora'], 0, ',', '.') : '-' ?></td>
            <td class="text-end"><?= number_format($e['Jornal'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

