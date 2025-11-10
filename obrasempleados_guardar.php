<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    exit("Sesión expirada");
}

$empresaId = $_SESSION["EmpresaId"];

try {
    if (empty($_POST["ObraId"])) {
        throw new Exception("ID de obra no proporcionado");
    }
    
    $obraId = intval($_POST["ObraId"]);
    if ($obraId <= 0) {
        throw new Exception("ID de obra inválido");
    }
    
    // Verificar que la obra pertenece a la empresa
    $stmt = $pdo->prepare("SELECT ObraId FROM Obras WHERE ObraId=? AND EmpresaId=?");
    $stmt->execute([$obraId, $empresaId]);
    if (!$stmt->fetch()) {
        throw new Exception("La obra no existe o no pertenece a su empresa");
    }
    
    // Obtener empleados seleccionados
    $empleadosIds = [];
    if (!empty($_POST["EmpleadosIds"]) && is_array($_POST["EmpleadosIds"])) {
        foreach ($_POST["EmpleadosIds"] as $empId) {
            $empId = intval($empId);
            if ($empId > 0) {
                // Verificar que el empleado pertenece a la empresa
                $stmt = $pdo->prepare("SELECT EmpleadoId FROM Empleados WHERE EmpleadoId=? AND EmpresaId=?");
                $stmt->execute([$empId, $empresaId]);
                if ($stmt->fetch()) {
                    $empleadosIds[] = $empId;
                }
            }
        }
    }
    
    // Iniciar transacción
    $pdo->beginTransaction();
    
    try {
        // Eliminar todas las asignaciones actuales de esta obra
        $stmt = $pdo->prepare("DELETE FROM Obras_Empleados WHERE ObraId=?");
        $stmt->execute([$obraId]);
        
        // Insertar las nuevas asignaciones
        if (!empty($empleadosIds)) {
            $stmt = $pdo->prepare("INSERT INTO Obras_Empleados (ObraId, EmpleadoId) VALUES (?, ?)");
            foreach ($empleadosIds as $empId) {
                $stmt->execute([$obraId, $empId]);
            }
        }
        
        // Confirmar transacción
        $pdo->commit();
        echo "ok";
        
    } catch (Exception $e) {
        // Revertir transacción en caso de error
        $pdo->rollBack();
        throw $e;
    }
    
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Error de base de datos: " . $e->getMessage();
} catch (Exception $e) {
    echo $e->getMessage();
}
?>




