<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"]) || !isset($_SESSION["TipoCosto"])) {
    die("Acceso no autorizado");
}

$empresaId = $_SESSION["EmpresaId"];
$tipoCosto = $_SESSION["TipoCosto"];
$registrosPorPagina = 10;
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($paginaActual - 1) * $registrosPorPagina;

// Total
$stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM TiposCostoObra WHERE EmpresaId = :empresaId AND TipoCosto = :tipoCosto");
$stmtTotal->execute([":empresaId" => $empresaId, ":tipoCosto" => $tipoCosto]);
$totalRegistros = $stmtTotal->fetchColumn();
$totalPaginas = ceil($totalRegistros / $registrosPorPagina);

// Datos
$stmt = $pdo->prepare("SELECT * FROM TiposCostoObra 
                       WHERE EmpresaId = :empresaId AND TipoCosto = :tipoCosto 
                       ORDER BY Costo  
                       LIMIT :offset, :limite");
$stmt->bindParam(":empresaId", $empresaId, PDO::PARAM_INT);
$stmt->bindParam(":tipoCosto", $tipoCosto, PDO::PARAM_STR);
$stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
$stmt->bindParam(":limite", $registrosPorPagina, PDO::PARAM_INT);
$stmt->execute();
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Costo</th>
            <th>Tipo Costo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($registros): ?>
            <?php foreach ($registros as $fila): ?>
                <tr>
                    <td><?= $fila["CostoId"] ?></td>
                    <td><?= htmlspecialchars($fila["Costo"]) ?></td>
                    <td><?= htmlspecialchars($fila["TipoCosto"]) ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm btnEditar" 
                            data-id="<?= $fila["CostoId"] ?>" 
                            data-costo="<?= htmlspecialchars($fila["Costo"]) ?>">
                            Editar
                        </button>
                        <button class="btn btn-danger btn-sm btnBorrar" data-id="<?= $fila["CostoId"] ?>">Borrar</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center text-muted">No hay registros</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Paginación AJAX -->
<nav>
    <ul class="pagination justify-content-center">
        <?php if ($paginaActual > 1): ?>
            <li class="page-item"><a class="page-link page-link-ajax" href="#" data-pagina="<?= $paginaActual - 1 ?>">Anterior</a></li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <li class="page-item <?= ($i == $paginaActual) ? 'active' : '' ?>">
                <a class="page-link page-link-ajax" href="#" data-pagina="<?= $i ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($paginaActual < $totalPaginas): ?>
            <li class="page-item"><a class="page-link page-link-ajax" href="#" data-pagina="<?= $paginaActual + 1 ?>">Siguiente</a></li>
        <?php endif; ?>
    </ul>
</nav>
