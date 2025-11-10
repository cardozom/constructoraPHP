<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    exit("Sesión no válida");
}

$empresaId = $_SESSION["EmpresaId"];
$porPagina = 5;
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
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Obra</th>
            <th>Fecha Inicio</th>
            <th>Contacto</th>
            <th>Teléfono</th>
            <th>Mail</th>
            <th>Estado</th>
            <th>Saldo</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($obras as $o): ?>
        <tr>
            <td><?= htmlspecialchars($o['Obra']) ?></td>
            <td><?= date('d/m/Y', strtotime($o['Fecha_inicio'])) ?></td>
            <td><?= htmlspecialchars($o['Contacto'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['Telefono'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['Mail'] ?? '-') ?></td>
            <td><?= htmlspecialchars($o['EstadoObra'] ?? '-') ?></td>
            <td><?= number_format($o['Saldo'], 0, ',', '.') ?></td>
            <td><?= $o['Precio'] ? number_format($o['Precio'], 0, ',', '.') : '-' ?></td>
            <td>
                <button class="btn btn-sm btn-warning" onclick="abrirModal(<?= $o['ObraId'] ?>)">✏️</button>
                <button class="btn btn-sm btn-danger" onclick="eliminarObra(<?= $o['ObraId'] ?>)">🗑️</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<nav>
    <ul class="pagination">
        <?php for($i=1;$i<=$totalPaginas;$i++): ?>
            <li class="page-item <?= ($i==$pagina)?'active':'' ?>">
                <a class="page-link" href="javascript:cargarTabla(<?= $i ?>)"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>

