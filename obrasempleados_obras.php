<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    exit("Sesión no válida");
}

$empresaId = $_SESSION["EmpresaId"];
$porPagina = 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $porPagina;

$total = $pdo->prepare("SELECT COUNT(*) FROM Obras WHERE EmpresaId=?");
$total->execute([$empresaId]);
$totalReg = $total->fetchColumn();
$totalPaginas = ceil($totalReg / $porPagina);

$sql = "SELECT o.*, eo.EstadoObra 
        FROM Obras o
        LEFT JOIN EstadoObras eo ON o.EstadoObraId = eo.EstadoObraId
        WHERE o.EmpresaId=?
        ORDER BY ObraId DESC LIMIT $inicio,$porPagina";
$stmt = $pdo->prepare($sql);
$stmt->execute([$empresaId]);
$obras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<table class="table table-bordered table-striped table-sm">
    <thead class="table-dark">
        <tr>
            <th>Obra</th>
            <th>Fecha Inicio</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($obras)): ?>
        <tr>
            <td colspan="4" class="text-center text-muted">No hay obras disponibles</td>
        </tr>
        <?php else: ?>
        <?php foreach($obras as $o): ?>
        <tr>
            <td><?= htmlspecialchars($o['Obra']) ?></td>
            <td><?= date('d/m/Y', strtotime($o['Fecha_inicio'])) ?></td>
            <td><?= htmlspecialchars($o['EstadoObra'] ?? '-') ?></td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="seleccionarObra(<?= $o['ObraId'] ?>, '<?= htmlspecialchars(addslashes($o['Obra']), ENT_QUOTES, 'UTF-8') ?>')">📋 Seleccionar</button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php if ($totalPaginas > 1): ?>
<nav>
    <ul class="pagination pagination-sm">
        <?php for($i=1;$i<=$totalPaginas;$i++): ?>
            <li class="page-item <?= ($i==$pagina)?'active':'' ?>">
                <a class="page-link" href="javascript:cargarObras(<?= $i ?>)"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

