<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    exit("Sesión expirada");
}

$empresaId = $_SESSION["EmpresaId"];
$accion = $_POST['accion'] ?? 'guardar';

try {
    if ($accion == "eliminar") {
        if (empty($_POST["ObraId"])) {
            throw new Exception("ID de obra no proporcionado");
        }
        
        $id = intval($_POST["ObraId"]);
        if ($id <= 0) {
            throw new Exception("ID de obra inválido");
        }
        
        $stmt = $pdo->prepare("DELETE FROM Obras WHERE ObraId=? AND EmpresaId=?");
        $stmt->execute([$id, $empresaId]);
        
        // Verificar si se eliminó algún registro
        if ($stmt->rowCount() == 0) {
            throw new Exception("No se pudo eliminar la obra. Puede que no exista o no tenga permisos.");
        }
        
        echo "ok";
    } else {
        $id = $_POST["ObraId"] ?? null;
        
        // Validar campos requeridos
        if (empty($_POST["Obra"])) {
            throw new Exception("El campo Obra es requerido");
        }
        if (empty($_POST["Fecha_inicio"])) {
            throw new Exception("El campo Fecha Inicio es requerido");
        }
        if (!isset($_POST["Saldo"]) || $_POST["Saldo"] === '') {
            throw new Exception("El campo Saldo es requerido");
        }
        
        $obra = trim($_POST["Obra"]);
        
        // Convertir fecha de DATE a DATETIME (agregar hora 00:00:00)
        $fechaInicio = $_POST["Fecha_inicio"];
        if ($fechaInicio) {
            $fechaInicio = $fechaInicio . " 00:00:00";
        }
        
        $contacto = !empty($_POST["Contacto"]) ? trim($_POST["Contacto"]) : null;
        $telefono = !empty($_POST["Telefono"]) ? trim($_POST["Telefono"]) : null;
        $mail = !empty($_POST["Mail"]) ? trim($_POST["Mail"]) : null;
        $saldo = intval($_POST["Saldo"]);
        
        // Convertir fecha de DATE a DATETIME (agregar hora 00:00:00)
        $fechaCierre = $_POST["Fecha_Cierre"] ?? null;
        if ($fechaCierre && $fechaCierre != '') {
            $fechaCierre = $fechaCierre . " 00:00:00";
        } else {
            $fechaCierre = null;
        }
        
        // Procesar Etapas desde checkbox (0 o 1)
        // Si el checkbox está marcado, $_POST["Etapas"] = "1", si no está marcado, no existe en $_POST
        $etapas = isset($_POST["Etapas"]) && $_POST["Etapas"] == "1" ? 1 : 0;
        
        // Procesar ConfiguracionCertificadoId desde checkbox (0 o 1)
        // Si el checkbox está marcado, $_POST["ConfiguracionCertificadoId"] = "1", si no está marcado, no existe en $_POST
        $configuracionCertificadoId = isset($_POST["ConfiguracionCertificadoId"]) && $_POST["ConfiguracionCertificadoId"] == "1" ? 1 : 0;
        
        $precio = !empty($_POST["Precio"]) ? intval($_POST["Precio"]) : null;

        if ($id) {
            // Modificación: NO modificar EstadoObraId, mantener el que ya tiene
            $stmt = $pdo->prepare("UPDATE Obras 
                SET Obra=?, Fecha_inicio=?, Contacto=?, Telefono=?, Mail=?, Saldo=?, 
                    Fecha_Cierre=?, Etapas=?, ConfiguracionCertificadoId=?, Precio=?
                WHERE ObraId=? AND EmpresaId=?");
            $stmt->execute([
                $obra, $fechaInicio, $contacto, $telefono, $mail, $saldo, 
                $fechaCierre, $etapas, $configuracionCertificadoId, $precio, 
                $id, $empresaId
            ]);
        } else {
            // Alta: EstadoObraId siempre en 1
            $estadoObraId = 1;
            $stmt = $pdo->prepare("INSERT INTO Obras (EmpresaId, Obra, Fecha_inicio, Contacto, Telefono, Mail, EstadoObraId, Saldo, Fecha_Cierre, Etapas, ConfiguracionCertificadoId, Precio) 
                                   VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([
                $empresaId, $obra, $fechaInicio, $contacto, $telefono, $mail, 
                $estadoObraId, $saldo, $fechaCierre, $etapas, $configuracionCertificadoId, $precio
            ]);
        }
        echo "ok";
    }
} catch (Exception $e) {
    // Capturar todos los errores (validación, PDO, etc.)
    $errorMsg = $e->getMessage();
    
    // Si es un error de PDO, mostrar información más detallada
    if ($e instanceof PDOException) {
        $errorMsg = "Error de base de datos: " . $errorMsg;
    }
    
    echo $errorMsg;
}
?>

