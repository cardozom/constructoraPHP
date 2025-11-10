<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"]) || !isset($_SESSION["TipoCosto"])) {
    die("Acceso no autorizado");
}

$empresaId = $_SESSION["EmpresaId"];
$tipoCosto = $_SESSION["TipoCosto"];
$accion = $_POST["accion"] ?? "";

switch ($accion) {
    case 'guardar':
        $costoId = $_POST["CostoId"] ?? "";
        $costo = trim($_POST["Costo"]);

        if ($costoId == "") {
            $stmt = $pdo->prepare("INSERT INTO TiposCostoObra (EmpresaId, Costo, TipoCosto) 
                                   VALUES (:empresaId, :costo, :tipoCosto)");
            $stmt->execute([
                ":empresaId" => $empresaId,
                ":costo" => $costo,
                ":tipoCosto" => $tipoCosto
            ]);
            echo "Registro agregado correctamente";
        } else {
            $stmt = $pdo->prepare("UPDATE TiposCostoObra 
                                   SET Costo = :costo 
                                   WHERE CostoId = :id AND EmpresaId = :empresaId AND TipoCosto = :tipoCosto");
            $stmt->execute([
                ":costo" => $costo,
                ":id" => $costoId,
                ":empresaId" => $empresaId,
                ":tipoCosto" => $tipoCosto
            ]);
            echo "Registro actualizado correctamente";
        }
        break;

    case 'borrar':
        $id = $_POST["CostoId"] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM TiposCostoObra 
                               WHERE CostoId = :id AND EmpresaId = :empresaId AND TipoCosto = :tipoCosto");
        $stmt->execute([
            ":id" => $id,
            ":empresaId" => $empresaId,
            ":tipoCosto" => $tipoCosto
        ]);
        echo "Registro eliminado correctamente";
        break;

    default:
        echo "Acción no válida";
}
