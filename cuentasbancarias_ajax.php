<?php
require_once "verificarsession.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    die("Sesión expirada");
}
$empresaId = $_SESSION["EmpresaId"];
require_once("conexion.php");

$accion = $_REQUEST["accion"] ?? "";

if($accion=="listar"){
    $pagina = $_GET["pagina"] ?? 1;
    $limite = 10;
    $offset = ($pagina-1)*$limite;

    $total = $pdo->prepare("SELECT COUNT(*) FROM BancosCuentas WHERE EmpresaId=?");
    $total->execute([$empresaId]);
    $totalReg = $total->fetchColumn();

    $stmt = $pdo->prepare("SELECT * FROM BancosCuentas 
                           WHERE EmpresaId=? 
                           ORDER BY Banco, Cuenta LIMIT $limite OFFSET $offset");
    $stmt->execute([$empresaId]);
    $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table class='table table-striped table-sm'>";
    echo "<thead><tr><th>Banco</th><th>Cuenta</th><th>CBU</th><th>Saldo</th><th>Acciones</th></tr></thead><tbody>";
    foreach($cuentas as $c){
        $json = htmlspecialchars(json_encode($c),ENT_QUOTES,'UTF-8');
        $saldo = number_format($c['Saldo'], 2, ',', '.');
        $bancoEsc = htmlspecialchars($c['Banco'] ?? '', ENT_QUOTES, 'UTF-8');
        $cuentaEsc = htmlspecialchars($c['Cuenta'] ?? '', ENT_QUOTES, 'UTF-8');
        $cbuEsc = htmlspecialchars($c['CBU'] ?? '', ENT_QUOTES, 'UTF-8');
        echo "<tr>
                <td>$bancoEsc</td>
                <td>$cuentaEsc</td>
                <td>$cbuEsc</td>
                <td>$saldo</td>
                <td>
                  <button class='btn btn-sm btn-warning' onclick='abrirModal(JSON.parse(`$json`))'>✏️</button>
                  <button class='btn btn-sm btn-danger' onclick='eliminarCuenta({$c['CuentaId']})'>🗑️</button>
                </td>
              </tr>";
    }
    echo "</tbody></table>";

    $paginas = ceil($totalReg/$limite);
    if($paginas > 0){
        echo "<nav><ul class='pagination'>";
        for($i=1;$i<=$paginas;$i++){
            $active = ($i==$pagina)?"active":"";
            echo "<li class='page-item $active'><a class='page-link' href='#' onclick='cargarCuentas($i)'>$i</a></li>";
        }
        echo "</ul></nav>";
    }
}

if($accion=="guardar"){
    try {
        $id = $_POST["CuentaId"] ?? "";
        $banco = trim($_POST["Banco"]);
        $cuenta = trim($_POST["Cuenta"]);
        $cbu = trim($_POST["CBU"]);
        $saldo = $_POST["Saldo"];

        if($id){
            $sql = "UPDATE BancosCuentas SET Banco=?, Cuenta=?, CBU=?, Saldo=? 
                    WHERE CuentaId=? AND EmpresaId=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$banco, $cuenta, $cbu, $saldo, $id, $empresaId]);
            echo "Cuenta bancaria actualizada";
        } else {
            $sql = "INSERT INTO BancosCuentas(EmpresaId, Banco, Cuenta, CBU, Saldo)
                    VALUES(?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$empresaId, $banco, $cuenta, $cbu, $saldo]);
            echo "Cuenta bancaria agregada";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

if($accion=="eliminar"){
    try {
        $id = $_POST["CuentaId"];
        $stmt = $pdo->prepare("DELETE FROM BancosCuentas WHERE CuentaId=? AND EmpresaId=?");
        $stmt->execute([$id, $empresaId]);
        echo "Cuenta bancaria eliminada";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

